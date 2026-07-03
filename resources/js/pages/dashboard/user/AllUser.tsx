import DashboardLayout from "@/layouts/dashboard/dashboard-layout";
import { Head } from "@inertiajs/react";
import TableUser from "@/components/TableUser";

export default function AllUser() {
    return (
        <>
            <Head>
                <title>Semua Pengguna</title>
                <link 
                    href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" 
                    rel="stylesheet"
                />
            </Head>
            
            <div className="font-['Open_Sans']">
                <DashboardLayout title="Semua Pengguna">
                    <div className="flex flex-col">
                        <TableUser endpoint="/user/all" />
                    </div>
                </DashboardLayout>
            </div>
        </>
    );
}