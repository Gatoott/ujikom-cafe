import { useState } from "react";
import CardLogin from "../../components/auth/CardLogin";
import HeaderAuth from "../../components/auth/HeaderAuth";
import Nav from "../../components/auth/Nav";
import { IonContent, IonPage, useIonRouter } from "@ionic/react";

function Login () {
    const url = import.meta.env.VITE_API_URL
    const [mode, setMode] = useState<"masuk" | "daftar">("masuk")
    const router = useIonRouter();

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

            const isSementara = Number(result.data.user.is_password_sementara) === 1;

            localStorage.setItem("token", result.data.token);
            localStorage.setItem("is_password_sementara", String(isSementara));

            router.navigateRoot("/home");
        } catch (err) {
            setError(err instanceof Error ? err.message : "Terjadi kesalahan");
        } finally {
            setLoading(false);
        }
    }

    return (
        <IonPage>
            <IonContent>
                <div className="min-h-screen w-full justify-center bg-putih-dikit text-black">
                    <HeaderAuth desk={mode === 'masuk' ? 'Masuk Sebagai Pelanggan' : 'Daftar Sebagai Pelanggan'}/>
                    <div className="p-4">
                        <Nav mode={mode} setMode={setMode}/>
                        <CardLogin mode={mode} setNoHp={setNoHp} setPassword={setPassword} setKonfirmasi={setKonfirmasi} loginRegis={loginRegis} error={error} loading={loading}/>
                    </div>
                </div>
            </IonContent>
        </IonPage>
    );
};

export default Login;
