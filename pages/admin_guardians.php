<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Guardians - Admin Dashboard</title>
    <?php include '../components/header.php'; ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            font-family: Inter, sans-serif;
        }

        .container {
            display: flex;
            height: 100vh;
        }

        .main {
            flex: 1;
            padding: 20px;
        }

        .main h1 {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .main p {
            font-size: 12px;
            color: #555;
        }

        .relative {
            position: relative;
            overflow-x: auto;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        table {
            width: 100%;
            text-align: left;
            border-collapse: collapse;
        }

        thead {
            background-color: #F8FAFC;
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #E5E7EB;
        }

        th {
            text-transform: uppercase;
            font-size: 12px;
            color: #4B5563;
        }

        td {
            font-size: 14px;
            color: #111827;
        }

        a {
            color: #3B82F6;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <?php $activePage = 'admin_guardians'; ?>
    <?php include '../components/sidebar.php'; ?>

    <div class="w-full h-screen flex justify-center items-center p-6">
        <div class="w-full max-w-5xl p-10 bg-white shadow-lg rounded-lg h-[calc(100vh-3rem)] overflow-y-auto">
            <div class="main">
                <h1>Guardians</h1>
                <p>List of all registered guardians and their patient relationships.</p>

                <div class="relative">
                    <table>
                        <thead>
                            <tr>
                                <th>NAME</th>
                                <th>EMAIL</th>
                                <th>MOBILE NUMBER</th>
                                <th>PATIENT NAME</th>
                                <th>RELATIONSHIP</th>
                            </tr>
                        </thead>
                        <tbody id="guardian-table-body">
                            <tr><td colspan="5">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    fetch('../controller/admin_guardian_controller.php')
        .then(res => res.json())
        .then(data => {
            const tbody = document.getElementById('guardian-table-body');
            tbody.innerHTML = '';

            if (!Array.isArray(data) || data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5">No guardians found.</td></tr>';
                return;
            }

            data.forEach(guardian => {
                const fullName = `${guardian.last_name}, ${guardian.first_name}`;
                const patientName = guardian.patient_name || 'Not specified';
                const relationship = guardian.relationship || 'Not specified';

                const row = `
                    <tr>
                        <td>${fullName}</td>
                        <td>${guardian.email}</td>
                        <td>${guardian.mobile_number}</td>
                        <td>${patientName}</td>
                        <td>${relationship}</td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        })
        .catch(error => {
            console.error('Error loading guardians:', error);
            document.getElementById('guardian-table-body').innerHTML = '<tr><td colspan="5">Failed to load data.</td></tr>';
        });
});
</script>
</body>
</html>
