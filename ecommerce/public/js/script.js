// Tambah efek terminal-like jika perlu
function updateQuantity(key, quantity) {
    console.log('$ update quantity ' + key + ' to ' + quantity);
}

function removeItem(key) {
    if (confirm('$ remove item ' + key + '?')) {
        window.location.href = 'index.php?page=customer/cart&remove=' + key;
    }
}
