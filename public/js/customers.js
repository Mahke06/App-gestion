const deleteCustomer = document.getElementById('deleteCustomer');
if (deleteCustomer) {
    deleteCustomer.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        const id = button?.dataset.customerId;
        if (!id || !/^\d+$/.test(id)) { event.preventDefault(); return; }
        document.getElementById('deleteCustomerName').textContent = button.dataset.customerName;
        document.getElementById('deleteCustomerForm').action = `/customers/${id}/delete`;
    });
}
