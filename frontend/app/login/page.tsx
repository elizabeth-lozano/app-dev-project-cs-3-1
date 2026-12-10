"use client";

import Link from "next/link";
import { useState } from "react";

export default function LoginPage(){
    const [email, setEmail] = useState("");
    const [password, setPassword] = useState("");
    const [message, setMessage] = useState("");
    
    function handleLogin(event: React.FormEvent<HTMLFormElement>
    ) {
        event.preventDefault();
        
        if (!email || !password) {
        setMessage("Please fill in all fields.");
        return;
        }

        setMessage(
        "For submitted sucessfully!" +
        "Authentication is not implemented yet."
        );

    }

    return (
        <div>
            <div>
                <Link href="/">
                    CS Portal
                </Link>

                <h1> Welcome Back</h1>
                <p> Please login to continue.</p>

                <form onSubmit={handleLogin}>
                    <div>
                        <label htmlFor="email">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            placeholder="Enter your email"
                            value={email}
                            onChange={(event) =>
                                setEmail(event.target.value)
                            }
                            required
                        />
                    </div>
                   
                    <div>
                        <label htmlFor="password">
                            Password
                        </label>
                        <input
                            type="password"
                            id="password"
                            placeholder="Enter your password"
                            value={password}
                            onChange={(event) =>
                                setPassword(event.target.value)
                            }
                            required
                        />
                    </div>

                    {message && (
                        <p>
                            {message}
                        </p>
                    )}

                    <button 
                        type="submit"
                    >
                        Login
                    </button>
                    <p>
                        <Link href="/">
                            Back to Home
                        </Link>
                    </p>
                </form>
            </div>
        </div>
    );
}