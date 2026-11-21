import { useState } from "react"
import CardLogin from "../../components/auth/CardLogin"
import HeaderAuth from "../../components/auth/HeaderAuth"
import Nav from "../../components/auth/Nav"
import { Navigate, useNavigate } from "react-router"
import CardGantiPw from "../../components/auth/CardGantiPw"
import { useIonRouter } from "@ionic/react"

function GantiPassword() {
    const url = import.meta.env.VITE_API_URL
    const router = useIonRouter();

    const token = localStorage.getItem('token');
    const is_sementara = localStorage.getItem('is_password_sementara');

    const [password, setPassword] = useState("")
    const [konfirmasi, setKonfirmasi] = useState("")
    const [error, setError] = useState("");
    const [loading, setLoading] = useState(false);

    
    async function gantiPw() {
        setError("");
        setLoading(true);

        try {
            const res = await fetch(`${url}/ganti-pw`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    Authorization: `Bearer ${token}`,
                },
                body: JSON.stringify({
                    password, password_confirmation: konfirmasi
                }),
            });

            const result = await res.json();

            if (!res.ok) {
                const pesan = result.errors
                    ? (Object.values(result.errors).flat()[0] as string)
                    : result.message;
                throw new Error(pesan || "Terjadi kesalahan");
            }

            localStorage.setItem("is_password_sementara", "false");
            router.navigateRoot("/home");
        } catch (err) {
            setError(err instanceof Error ? err.message : "Terjadi kesalahan");
        } finally {
            setLoading(false);
        }
    }

    if (!token) {
        return <Navigate to="/login" replace />;
    }

    if (is_sementara !== 'true') {
        return <Navigate to="/home" replace />;
    }
    

    return (
        <div className="min-h-screen w-full justify-center bg-putih-dikit text-black">
            <HeaderAuth desk="Ganti Password"/>
            <div className="p-4">
                <CardGantiPw setPassword={setPassword} setKonfirmasi={setKonfirmasi} gantiPw={gantiPw} error={error} loading={loading}/>
            </div>
        </div>
    )
}

export default GantiPassword