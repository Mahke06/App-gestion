#!/usr/bin/env bash
set -euo pipefail

BASE_URL="${BASE_URL:-http://localhost:8080}"
API="$BASE_URL/api/v1/commandes"
HERE="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REFERENCE_DIR="${V1_REFERENCE_DIR:-$HERE/reference/v1}"
MODE="${1:-compare}"

if [[ "$MODE" != "record" && "$MODE" != "compare" ]]; then
    echo "Utilisation : $0 [record|compare]" >&2
    exit 2
fi

if [[ "$MODE" == "compare" && ! -d "$REFERENCE_DIR" ]]; then
    echo "Aucune réponse de référence. Lance d'abord : $0 record" >&2
    exit 1
fi

TMP_DIR="$(mktemp -d)"
trap 'rm -rf "$TMP_DIR"' EXIT

request() {
    local name="$1"
    shift
    curl --silent --show-error -D "$TMP_DIR/$name.headers" "$@" -o "$TMP_DIR/$name.body" \
        -w '%{http_code}' > "$TMP_DIR/$name.status"
}

# Six vérifications sans modifier la base : liste, lecture, deux erreurs
# de création, commande absente et suppression d'une commande absente.
request liste "$API"
request une "$API/1"
request inexistante "$API/999999"
request creation_invalide -X POST "$API" \
    -H 'Content-Type: application/json' \
    -d '{}'
request client_inexistant -X POST "$API" \
    -H 'Content-Type: application/json' \
    -d '{"id_customer":999999,"quantities":{"1":1}}'
request suppression_inexistante "$API/999999" -X DELETE

# On compare le code HTTP et le contenu. Les en-têtes ne sont pas comparés,
# car la v1 ajoute des en-têtes de dépréciation.
for name in liste une inexistante creation_invalide client_inexistant suppression_inexistante; do
    if [[ "$MODE" == "record" ]]; then
        mkdir -p "$REFERENCE_DIR"
        cp "$TMP_DIR/$name.status" "$REFERENCE_DIR/$name.status"
        cp "$TMP_DIR/$name.body" "$REFERENCE_DIR/$name.body"
    else
        diff -u "$REFERENCE_DIR/$name.status" "$TMP_DIR/$name.status"
        diff -u "$REFERENCE_DIR/$name.body" "$TMP_DIR/$name.body"
    fi
done

if [[ "$MODE" == "record" ]]; then
    echo "Les six réponses de référence sont enregistrées dans $REFERENCE_DIR"
else
    echo "Les six réponses de la v1 correspondent aux références."
fi
