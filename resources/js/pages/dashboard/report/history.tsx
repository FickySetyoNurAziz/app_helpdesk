import DashboardLayout from "@/layouts/dashboard/dashboard-layout";
import { Head } from "@inertiajs/react";

import Table from "@/components/table";

export default function HistoryReport() {
    return  (
        <>
            <Head>
                <title>Riwayat Laporan</title>
                <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet"/>
            </Head>
            
            <div className="font-['Open_Sans']">
                <DashboardLayout title="Dashboard">
                    <div className="flex flex-col">
                        <Table />
                    </div>
                </DashboardLayout>
            </div>
        </>
    );
}