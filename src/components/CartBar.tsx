import { useNavigate } from "react-router";

function CartBar({ totalItem, totalHarga }: any) {
  const navigate = useNavigate();

  if (totalItem === 0) return null;
  

  return (
    <div className="flex items-center justify-between bg-second text-white font-bold rounded-lg mx-4 mb-3 px-5 py-4 cursor-pointer" onClick={() => navigate('/keranjang')}>
      <span className="text-sm">{totalItem} Item di Keranjang</span>
      <span className="text-primary text-lg">{'Rp ' + totalHarga.toLocaleString("id-ID")}</span>
    </div>
  );
}

export default CartBar;