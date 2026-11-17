function CartBar({ totalItem, totalHarga }: any) {
  if (totalItem === 0) return null;

  return (
    <div className="flex items-center justify-between bg-second text-white font-bold rounded-lg mx-4 mb-3 px-5 py-4">
      <span className="text-sm">{totalItem} Item di Keranjang</span>
      <span className="text-primary text-lg">{'Rp ' + totalHarga.toLocaleString("id-ID")}</span>
    </div>
  );
}

export default CartBar;