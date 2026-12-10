import Link from "next/link";

export default function HomePage() {
    return (
        <div>
            <section>
                <div>
                    <h1>Welcome to the CS Portal</h1>
                    <p>
                        Your student learning portal built
                        using Next.js and TypeScript.
                    </p>
                    <div>
                        <Link href="/login">
                            Get Started
                        </Link>
                    </div>
                </div>
            </section>
        </div>
    )
}