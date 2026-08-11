@extends('navbarlogout')

@section('title', 'POS | GreenTea')

@section('content')
    <div class="container-fluid py-3">
        <div class="row">
            {{-- ฝั่งซ้าย: เมนูสินค้า --}}
            <div class="col-lg-8 col-md-12 mb-3">
                <h4 class="fw-bold mb-3 text-success">☕ เมนูสินค้า</h4>
                <div class="row g-3">
                    @foreach ($products as $product)
                        <div class="col-md-4 col-lg-3 position-relative">
                            <div class="card h-100 shadow-sm border-0 product-card" style="cursor:pointer;"
                                onclick="addToCart({{ $product->id }})">
                                {{-- ปุ่ม Edit --}}
                                <a href="{{ route('products.edit', $product->id) }}"
                                    class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 m-2 d-flex justify-content-center align-items-center"
                                    style="width:30px; height:30px; z-index:10; font-size:14px;"
                                    onclick="event.stopPropagation()">✎</a>
                                <img src="{{ asset('storage/images/' . $product->image) }}" class="card-img-top"
                                    alt="{{ $product->name }}" style="height:150px; object-fit:cover;">
                                <div class="card-body text-center">
                                    <h6 class="fw-bold">{{ $product->name }}</h6>
                                    <p class="text-muted small">{{ $product->category }}</p>
                                    <p class="fw-bold text-success mb-0">฿{{ number_format($product->price, 2) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ฝั่งขวา: ตะกร้าสินค้า --}}
            <div class="col-lg-4 col-md-12">
                <h4 class="fw-bold mb-3 text-success">🧾 ตะกร้าสินค้า</h4>
                <div class="card shadow-sm">
                    <div class="card-body">

                        {{-- เลือกสมาชิก --}}
                        <div class="mb-3">
                            <label for="member" class="form-label">เลือกสมาชิก</label>
                            <select id="member" class="form-select">
                                <option value="">-- ลูกค้าทั่วไป --</option>
                                @foreach ($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- รายการสินค้า --}}
                        <ul class="list-group mb-3" id="cart-list"></ul>

                        {{-- รวมทั้งหมด --}}
                        <div class="border-top pt-2 mb-3 d-flex justify-content-between fw-bold">
                            <span>รวมทั้งหมด</span>
                            <span id="cart-total" class="text-success">฿0.00</span>
                        </div>

                        {{-- เงินลูกค้า --}}
                        <div class="mb-3">
                            <label for="paid" class="form-label">เงินลูกค้าให้</label>
                            <input type="number" id="paid" class="form-control" value="0" min="0">
                        </div>

                        {{-- เงินทอน --}}
                        <div class="mb-3">
                            <label for="change" class="form-label">เงินทอน</label>
                            <input type="text" id="change" class="form-control" value="0" readonly>
                        </div>

                        {{-- ปุ่มล้าง/ชำระ --}}
                        <div class="d-flex gap-2">
                            <button class="btn btn-danger w-50" onclick="clearCart()">ล้างตะกร้า</button>
                            <button class="btn btn-success w-50" onclick="checkout()">ชำระเงิน</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript --}}
    <script>
        let products = @json($products);
        let cart = [];

        // เพิ่มสินค้า
        function addToCart(id) {
            const product = products.find(p => p.id === id);
            if (!product) return;
            const item = cart.find(i => i.id === id);
            if (item) item.qty++;
            else cart.push({ ...product, qty: 1 });
            renderCart();
        }

        // ลบสินค้า
        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            renderCart();
        }

        // เปลี่ยนจำนวน
        function changeQty(id, delta) {
            const item = cart.find(i => i.id === id);
            if (!item) return;
            item.qty += delta;
            if (item.qty < 1) removeFromCart(id);
            else renderCart();
        }

        // ล้างตะกร้า
        function clearCart() {
            cart = [];
            renderCart();
            document.getElementById('paid').value = '';
            document.getElementById('change').value = 0;
            document.getElementById('member').value = '';
        }

        // render ตะกร้าและรวม
        function renderCart() {
            const list = document.getElementById('cart-list');
            list.innerHTML = '';
            let total = 0;
            cart.forEach(item => {
                const price = Number(item.price);
                const subtotal = price * item.qty;
                total += subtotal;
                list.innerHTML += `
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                        <div class="me-auto"><strong>${item.name}</strong><br><small class="text-muted">฿${price.toFixed(2)}</small></div>
                        <div class="d-flex align-items-center mt-2 mt-md-0">
                            <button class="btn btn-sm btn-outline-secondary me-1" onclick="changeQty(${item.id},-1)">-</button>
                            <span class="mx-1">${item.qty}</span>
                            <button class="btn btn-sm btn-outline-secondary ms-1" onclick="changeQty(${item.id},1)">+</button>
                            <span class="fw-bold text-success ms-2">฿${subtotal.toFixed(2)}</span>
                            <button class="btn btn-sm btn-outline-danger ms-2" onclick="removeFromCart(${item.id})">✖</button>
                        </div>
                    </li>`;
            });
            document.getElementById('cart-total').innerText = '฿' + total.toFixed(2);
            updateChange();
        }

        // อัพเดตเงินทอนอัตโนมัติ
        function updateChange() {
            const total = cart.reduce((sum, i) => sum + Number(i.price) * i.qty, 0);
            const paidInput = document.getElementById('paid').value;
            const paid = paidInput !== '' ? Number(paidInput) : 0;
            const change = paid - total;
            document.getElementById('change').value = change >= 0 ? change.toFixed(2) : 'ยังจ่ายไม่ครบ';
        }

        document.getElementById('paid').addEventListener('input', updateChange);

        // checkout
        async function checkout() {
            if (cart.length === 0) {
                alert('ยังไม่มีสินค้าในตะกร้า');
                return;
            }

            const memberId = document.getElementById('member').value || null;
            const memberName = memberId ? document.querySelector('#member option:checked').text : 'ลูกค้าทั่วไป';
            const total = cart.reduce((sum, i) => sum + Number(i.price) * i.qty, 0);
            const paid = Number(document.getElementById('paid').value) || 0;
            const change = paid - total;

            if (change < 0) {
                alert('เงินลูกค้ายังไม่ครบ');
                return;
            }

            try {
                const res = await fetch("{{ route('orders.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        member_id: memberId,
                        products: cart.map(item => ({
                            id: item.id,
                            name: item.name,
                            price: item.price,
                            qty: item.qty
                        })),
                        total: total,
                        paid: paid,
                        change: change
                    })
                });

                const result = await res.json();

                if (result.success) {
                    alert(`สั่งซื้อสำเร็จ! Order ID: ${result.order_id}\nสมาชิก: ${memberName}\nรวมทั้งหมด: ฿${total.toFixed(2)}\nเงินลูกค้าให้: ฿${paid.toFixed(2)}\nเงินทอน: ฿${change.toFixed(2)}`);
                    clearCart();
                } else {
                    alert('บันทึกไม่สำเร็จ');
                }
            } catch (err) {
                console.error(err);
                alert('เกิดข้อผิดพลาด');
            }
        }
    </script>
@endsection