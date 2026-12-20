
let cart = [];

const whatsappNumber = "628564277873";

const cartItems = document.getElementById("cart-items");
const cartCount = document.getElementById("cart-count");
const cartTotal = document.getElementById("cart-total");
const checkoutButton = document.getElementById("checkout-button");

// TAMBAH PRODUK
document.querySelectorAll(".add-button").forEach(button => {

    button.addEventListener("click", () => {

        const id = button.dataset.id;
        const name = button.dataset.name;
        const price = Number(button.dataset.price);

        const existing = cart.find(item => item.id === id);

        if (existing) {
            existing.quantity++;
        } else {
            cart.push({
                id,
                name,
                price,
                quantity: 1
            });
        }

        renderCart();

    });

});


// TAMPILKAN KERANJANG
function renderCart() {

    cartItems.innerHTML = "";

    if (cart.length === 0) {

        cartItems.innerHTML =
            '<p class="empty-cart">Keranjang masih kosong.</p>';

    }

    let total = 0;
    let totalQuantity = 0;

    cart.forEach((item, index) => {

        const subtotal = item.price * item.quantity;

        total += subtotal;
        totalQuantity += item.quantity;

        const div = document.createElement("div");

        div.className = "cart-item";

        const name = document.createElement("span");
        name.textContent =
            `${item.name} x ${item.quantity}`;

        const price = document.createElement("strong");
        price.textContent =
            "Rp " + subtotal.toLocaleString("id-ID");

        const remove = document.createElement("button");
        remove.textContent = "Hapus";
        remove.addEventListener("click", () => {
            cart.splice(index, 1);
            renderCart();
        });

        div.append(name, price, remove);

        cartItems.appendChild(div);

    });

    cartCount.textContent = totalQuantity + " item";

    cartTotal.textContent =
        "Total: Rp " + total.toLocaleString("id-ID");

    checkoutButton.disabled = cart.length === 0;

}


// CHECKOUT WHATSAPP
checkoutButton.addEventListener("click", () => {

    if (cart.length === 0) return;

    let message = "Halo Secla Coffee! Saya ingin memesan:\n\n";

    let total = 0;

    cart.forEach(item => {

        const subtotal = item.price * item.quantity;

        total += subtotal;

        message +=
            `${item.name} x ${item.quantity} = Rp ${subtotal.toLocaleString("id-ID")}\n`;

    });

    message +=
        `\nTotal Pesanan: Rp ${total.toLocaleString("id-ID")}`;

    message += "\n\nMohon konfirmasi pesanan saya. Terima kasih!";

    const url =
        "https://wa.me/" +
        whatsappNumber +
        "?text=" +
        encodeURIComponent(message);

    window.open(url, "_blank");

});


// TAMPILKAN KERANJANG PERTAMA KALI
renderCart();
