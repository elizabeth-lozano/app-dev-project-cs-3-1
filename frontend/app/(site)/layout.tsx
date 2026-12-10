import Footer from "../components/layout/Footer";
import NavBar from "../components/layout/NavBar";

export default function SiteLayout({
    children,
}: { children: React.ReactNode }) {
    return (
        <div>
            <NavBar/>
            <main>
                {children}
            </main>
            <Footer/>
        </div>
    )
}
