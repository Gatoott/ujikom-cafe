function CardLogin ({mode, setNoHp, setPassword, setKonfirmasi, loginRegis, error, loading}: any) {
    
    return(
        <div className="p-4 bg-white rounded mt-3 shadow">
            
            <p>Nomor Whatsapp/HP</p>
            <input type="tel" placeholder="089123456789" className="w-full border-2 p-2" required onChange={(e) => setNoHp(e.target.value)}/>

            <p className="mt-3">Password</p>
            <input type="password" placeholder="Masukan password anda" className="w-full border-2 p-2" required onChange={(e) => setPassword(e.target.value)}/>

            <div className={`${mode === "daftar" ? "" : "hidden"}`} id="">
                <p className="mt-3">Konfirmasi Password</p>
                <input type="password" placeholder="Konfirmasi password anda" className="w-full border-2 p-2" onChange={(e) => setKonfirmasi(e.target.value)}/>
            </div>

            {error && (
                <div className="mt-4 p-3 rounded-lg bg-red-50 border border-red-300 text-red-600 text-sm">
                    {error}
                </div>
            )}

            <button onClick={loginRegis} disabled={loading} className="mt-4 p-3 font-bold border-2 text-center w-full bg-primary cursor-pointer disabled:opacity-50">
                Masuk
            </button>   

            <p className={`text-xs mt-2 text-center text-gray-600 ${mode === "masuk" ? "" : "hidden"}`}>Lupa password? Minta kasir untuk reset password anda</p>
        </div>
    )
}

export default CardLogin