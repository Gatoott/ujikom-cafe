function CardGantiPw ({setPassword, setKonfirmasi, gantiPw, error, loading}: any) {
    
    return(
        <div className="p-4 bg-white rounded mt-6 shadow">
            <p className="mt-3">Password Baru</p>
            <input type="password" placeholder="Masukan password anda" className="w-full border-2 p-2" required onChange={(e) => setPassword(e.target.value)}/>

            <div>
                <p className="mt-3">Konfirmasi Password Baru</p>
                <input type="password" placeholder="Konfirmasi password anda" className="w-full border-2 p-2" onChange={(e) => setKonfirmasi(e.target.value)}/>
            </div>

            {error && (
                <div className="mt-4 p-3 rounded-lg bg-red-50 border border-red-300 text-red-600 text-sm">
                    {error}
                </div>
            )}

            <button onClick={gantiPw} disabled={loading} className="mt-4 p-3 font-bold border-2 text-center w-full bg-primary cursor-pointer disabled:opacity-50">
                Ganti Password
            </button>   
        </div>
    )
}

export default CardGantiPw