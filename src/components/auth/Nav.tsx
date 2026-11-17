function Nav ({mode, setMode}: any) {
    return(
        <div className="flex w-full border-2 text-center font-bold justify-around">
            <div 
                onClick={() => setMode("masuk")}
                className={`flex-1 p-2 cursor-pointer transition-all duration-300 ease-in-out ${mode === "masuk" ? "bg-second text-primary" : "text-black"}` } id="masuk">
                <p>Masuk</p>
            </div>
            <div 
                onClick={() => setMode("daftar")}
                className={`flex-1 p-2 cursor-pointer transition-all duration-300 ease-in-out ${mode === "daftar" ? "bg-second text-primary" : "text-black"}`} id="Daftar">
                <p>daftar</p>
            </div>
        </div>
    );
}

export default Nav