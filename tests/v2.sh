#!/usr/bin/env bash
set -euo pipefail

BASE_URL="${BASE_URL:-http://localhost:8080}"
API="$BASE_URL/api/v2/commandes"
TMP_DIR="$(mktemp -d)"
trap 'rm -rf "$TMP_DIR"' EXIT

appel() {
    local nom="$1"
    local attendu="$2"
    shift 2

    local obtenu
    obtenu="$(curl --silent --show-error -o "$TMP_DIR/$nom.json" -w '%{http_code}' "$@")"
    if [[ "$obtenu" != "$attendu" ]]; then
        echo "$nom : code attendu $attendu, reçu $obtenu" >&2
        cat "$TMP_DIR/$nom.json" >&2
        exit 1
    fi

    php -r '$data = json_decode(file_get_contents($argv[1]), true); exit(is_array($data) ? 0 : 1);' \
        "$TMP_DIR/$nom.json" || {
            echo "$nom : la réponse n'est pas un JSON valide" >&2
            exit 1
        }
    echo "$nom : $obtenu"
}

appel liste 200 "$API"
appel pagination 200 "$API?page=1&limite=5"
appel filtre 200 "$API?statut=En%20attente"
appel lecture_absente 404 "$API/999999"
appel creation_invalide 400 -X POST "$API" \
    -H 'Content-Type: application/json' -d '{}'
appel suppression_absente 404 -X DELETE "$API/999999"
appel route_inconnue 404 "$BASE_URL/api/v2/inconnu"

php -r '$d=json_decode(file_get_contents($argv[1]), true); exit(isset($d["data"], $d["meta"]["page"], $d["meta"]["limite"], $d["meta"]["total"]) ? 0 : 1);' \
    "$TMP_DIR/liste.json" || { echo "La liste n'a pas le format data/meta attendu." >&2; exit 1; }
php -r '$d=json_decode(file_get_contents($argv[1]), true); exit(isset($d["erreur"]["code"], $d["erreur"]["message"]) && array_key_exists("champs", $d["erreur"]) ? 0 : 1);' \
    "$TMP_DIR/creation_invalide.json" || { echo "L'erreur v2 n'a pas le format code/message/champs attendu." >&2; exit 1; }

# Tests d'écriture disponibles avec une base de test contenant un client et un produit.
if [[ "${V2_TEST_WRITES:-0}" == "1" ]]; then
    client="${V2_CLIENT_ID:-}"
    produit="${V2_PRODUCT_ID:-}"
    if [[ ! "$client" =~ ^[0-9]+$ || ! "$produit" =~ ^[0-9]+$ ]]; then
        echo "Pour tester les écritures, indique V2_CLIENT_ID et V2_PRODUCT_ID." >&2
        exit 2
    fi

    code="$(curl --silent --show-error -D "$TMP_DIR/creation.headers" -o "$TMP_DIR/creation.json" \
        -w '%{http_code}' -X POST "$API" -H 'Content-Type: application/json' \
        -d "{\"id_customer\":$client,\"quantities\":{\"$produit\":1}}")"
    [[ "$code" == "201" ]] || { echo "Création : code attendu 201, reçu $code" >&2; cat "$TMP_DIR/creation.json" >&2; exit 1; }
    location="$(sed -n 's#^Location: *##Ip' "$TMP_DIR/creation.headers" | tr -d '\r')"
    id="${location##*/}"
    [[ "$id" =~ ^[0-9]+$ ]] || { echo "La création n'a pas renvoyé de Location valide." >&2; exit 1; }
    echo "creation : 201"

    code="$(curl --silent --show-error -o "$TMP_DIR/modification.json" -w '%{http_code}' \
        -X PUT "$BASE_URL$location" -H 'Content-Type: application/json' \
        -d "{\"quantities\":{\"$produit\":2}}")"
    [[ "$code" == "200" ]] || { echo "Modification : code attendu 200, reçu $code" >&2; cat "$TMP_DIR/modification.json" >&2; exit 1; }
    echo "modification : 200"

    code="$(curl --silent --show-error -o /dev/null -w '%{http_code}' -X DELETE "$BASE_URL$location")"
    [[ "$code" == "204" ]] || { echo "Suppression : code attendu 204, reçu $code" >&2; exit 1; }
    echo "suppression : 204"
fi

echo "Les tests v2 sont terminés."
