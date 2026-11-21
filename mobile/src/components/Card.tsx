function Card({ nama, kategori, harga, habis, onTambah }: any) {
  return (
    <div className="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden font-bold">
      {/* <img src="" alt={nama} className="w-full aspect-square object-cover" /> */}

      <div className="p-3">
        <p className="text-lg text-gray-800 line-clamp-2">{nama}</p>
        <p className="text-sm text-gray-500 line-clamp-2">{kategori}</p>

        <p className="text-lg font-extrabold mt-1">{'Rp ' + harga.toLocaleString('id-ID')}</p>

        <button onClick={onTambah} disabled={habis} className={`${habis ? 'bg-gray-200' : 'bg-primary'} w-full p-2.5 text-center rounded-lg mt-3 font-bold text-black transition-all duration-200 active:scale-95`}>
          {habis ? "Habis" : "+ Tambah"}
        </button>
      </div>
    </div>
  );
}

export default Card;