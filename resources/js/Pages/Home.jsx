import React, { useState } from "react";
import { router } from "@inertiajs/react";

export default function Login({ mensaje, errors }) {
    const [email, setEmail] = useState("");
    const [password, setPassword] = useState("");

    const handleSubmit = (e) => {
        e.preventDefault();
        router.post("/login", { email, password }, {
            onSuccess: (page) => {
                console.log("Respuesta backend:", page.props.mensaje);
            },
            onError: (errs) => {
                console.log("Errores de validación:", errs);
            }
        });
    };

    return (
        <div className="flex items-center justify-center min-h-screen bg-blue-900">
            <div className="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
                <h2 className="text-2xl font-bold mb-6 text-center text-blue-900">
                    Bienvenido
                </h2>

                {mensaje && (
                    <div className="mb-4 p-2 text-center text-white bg-blue-500 rounded">
                        {mensaje}
                    </div>
                )}

                <form onSubmit={handleSubmit} className="space-y-4">
                    <div>
                        <label htmlFor="email" className="block text-gray-700 mb-1">
                            Correo
                        </label>
                        <input
                            type="email"
                            id="email"
                            value={email}
                            onChange={(e) => setEmail(e.target.value)}
                            placeholder="correo@ejemplo.com"
                            required
                            className={`w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 ${
                                errors?.email ? "border-red-500" : "border-gray-300"
                            }`}
                        />
                        {errors?.email && (
                            <p className="text-red-500 text-sm mt-1">{errors.email}</p>
                        )}
                    </div>

                    <div>
                        <label htmlFor="password" className="block text-gray-700 mb-1">
                            Contraseña
                        </label>
                        <input
                            type="password"
                            id="password"
                            value={password}
                            onChange={(e) => setPassword(e.target.value)}
                            placeholder="********"
                            required
                            className={`w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 ${
                                errors?.password ? "border-red-500" : "border-gray-300"
                            }`}
                        />
                        {errors?.password && (
                            <p className="text-red-500 text-sm mt-1">{errors.password}</p>
                        )}
                    </div>

                    <button
                        type="submit"
                        className="w-full bg-blue-700 text-white py-2 rounded-lg hover:bg-blue-800 transition"
                    >
                        Iniciar Sesión
                    </button>
                </form>
            </div>
        </div>
    );
}
