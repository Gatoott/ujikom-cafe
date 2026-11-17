import { useState } from "react";
import CardLogin from "../../components/auth/CardLogin";
import HeaderAuth from "../../components/auth/HeaderAuth";
import Nav from "../../components/auth/Nav";
import { useNavigate } from "react-router";

function Login () {
    const url = import.meta.env.VITE_API_URL
    const [mode, setMode] = useState<"masuk" | "daftar">("masuk")
    const navigate = useNavigate()

    const [noHp, setNoHp] = useState("");
    const [password, setPassword] = useState("");
    const [konfirmasi, setKonfirmasi] = useState("");
    const [error, setError] = useState("");
    const [loading, setLoading] = useState(false);

    async function loginRegis() {
        setError("");
        setLoading(true);

        try {
            const endpoint = mode === "daftar" ? "register" : "login";

            const body = mode === "daftar"
                    ? { no_hp: noHp, password, password_confirmation: konfirmasi }
                    : { no_hp: noHp, password };

            const res = await fetch(`${url}/${endpoint}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                },
                body: JSON.stringify(body),
            });

            const result = await res.json();

            if (!res.ok) {
                const pesan = result.errors
                    ? (Object.values(result.errors).flat()[0] as string)
                    : result.message;
                throw new Error(pesan || "Terjadi kesalahan");
            }

            localStorage.setItem("token", result.data.token);
            navigate("/home");
        } catch (err) {
            setError(err instanceof Error ? err.message : "Terjadi kesalahan");
        } finally {
            setLoading(false);
        }
    }

    return (
        <div className="min-h-screen w-full justify-center bg-putih-dikit text-black">
            <HeaderAuth/>
            <div className="p-4">
                <Nav mode={mode} setMode={setMode}/>
                <CardLogin mode={mode} setNoHp={setNoHp} setPassword={setPassword} setKonfirmasi={setKonfirmasi} loginRegis={loginRegis} error={error} loading={loading}/>
            </div>
        </div>
    );
};

export default Login;
