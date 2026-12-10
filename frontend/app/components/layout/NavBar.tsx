import Link from "next/link";

export default function NavBar() {
    return (
        <header>
            <div className="container-nav">
                <Link href="/">
                    CS portal
                </Link>

                <nav>
                    <Link href="/">Home</Link>
                    <Link href="/Login">Login</Link>
                    <Link href="#feature">Feature</Link>
                </nav>
            </div>
        </header>
    )
}