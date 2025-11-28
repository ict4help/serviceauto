@extends('layouts.app')

@section('content')

<title>{{ __('general.Description') }}</title>

<div class="shadow p-2 text-start px-4"> 

    <div class="text-left fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Description')}}</b>
    </div><hr>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <div class="container p-4">
        <div class="row gx-5">
            <div class="col">
                <!-- Title -->
                <h2 class="text-center mb-3" style="font-weight:700; color:#2c3e50;">
                    <i class="fas fa-car-wrench"></i> Service Auto – Car Service & Workshop Management System
                </h2>

                <p class="text-center text-muted mb-4">
                    A complete solution for managing appointments, vehicles, mechanics, expenses, invoices, and more — built with Laravel 12.
                </p>

                <!-- Highlights -->
                <div class="p-3 mb-4" style="background:#f3f6fa; border-left:4px solid #3498db; border-radius:6px;">
                    <h4 style="color:#3498db;"><i class="fas fa-star"></i> Key Highlights</h4>
                    <ul>
                        <li><strong>Laravel 12</strong>, PHP 8.2.26, MySQL 9.1.0</li>
                        <li><strong>Full Source Code</strong> included</li>
                        <li>Admin Demo Credentials: <strong>admin@admin.com / admin123456</strong></li>
                        <li><a href="https://helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a> support</li>
                    </ul>
                </div>

                <!-- Demo -->
                <div class="p-3 mb-4" style="background:#ecf9f1; border-left:4px solid #27ae60; border-radius:6px;">
                    <h4 style="color:#27ae60;"><i class="fas fa-globe"></i> Live Demo</h4>
                    <p>Experience the application before purchasing:</p>
                    <a href="https://serviceautodemo.allinsidemarket.eu" class="btn btn-success" target="_blank">
                        <i class="fas fa-eye"></i> Open Demo
                    </a>
                </div>

                <!-- Features -->
                <div class="p-3 mb-4" style="background:#fdf6ec; border-left:4px solid #e67e22; border-radius:6px;">
                    <h4 style="color:#e67e22;"><i class="fas fa-list-check"></i> System Features</h4>

                    <ul>
                        <li><i class="fas fa-home text-primary"></i> <strong>Dashboard</strong> – Real-time insight into vehicles, appointments, expenses, and key performance stats.</li>
                        <li><i class="fas fa-calendar-check text-success"></i> <strong>Appointments</strong> – Schedule, organize, and track service bookings efficiently.</li>
                        <li><i class="fas fa-tools text-info"></i> <strong>Services</strong> – Define and customize the service types your workshop provides.</li>
                        <li><i class="fas fa-car text-danger"></i> <strong>Vehicles</strong> – Add customer vehicles and access their complete service history anytime.</li>
                        <li><i class="fas fa-building text-warning"></i> <strong>Company</strong> – Set up business information, branding, and system preferences.</li>
                        <li><i class="fas fa-user-gear text-primary"></i> <strong>Mechanics</strong> – Add staff members and assign them to specific tasks or services.</li>
                        <li><i class="fas fa-users text-success"></i> <strong>Clients</strong> – Store customer details and review all related services and invoices.</li>
                        <li><i class="fas fa-truck-field text-info"></i> <strong>Vendors</strong> – Keep track of suppliers, purchase sources, and external partners.</li>
                        <li><i class="fas fa-user-shield text-danger"></i> <strong>Users & Roles</strong> – Create system users, assign roles, and control permissions with precision.</li>
                        <li><i class="fas fa-clock-rotate-left text-warning"></i> <strong>User Activity</strong> – Review a complete activity log for transparency and security.</li>
                        <li><i class="fas fa-file-invoice-dollar text-primary"></i> <strong>Invoices</strong> – Generate clean, professional invoices and export them instantly.</li>
                        <li><i class="fas fa-boxes-stacked text-success"></i> <strong>Items</strong> – Organize workshop items, track usage, and monitor stock levels.</li>
                        <li><i class="fas fa-key text-info"></i> <strong>License Module</strong> – Secure your application using built-in license validation.</li>
                        <li><i class="fas fa-sync text-danger"></i> <strong>Update Module</strong> – Deploy updates and patches quickly through the integrated updater.</li>
                        <li><i class="fas fa-clock text-warning"></i> <strong>Cron Jobs</strong> – Automate routine tasks like log cleanup, cache refresh, and system maintenance.</li>
                    </ul>
                </div>

                <div class="p-3 mb-4" style="background:#eef5ff; border-left:4px solid #2980b9; border-radius:6px;">
                    <h4 style="color:#2980b9;"><i class="fas fa-server"></i> Server Requirements</h4>

                    <ul>
                        <li><i class="fas fa-check-circle text-primary"></i> PHP <strong>&gt;= 8.2.0</strong></li>
                        <li><i class="fas fa-check-circle text-primary"></i> cURL PHP Extension</li>
                        <li><i class="fas fa-check-circle text-primary"></i> OpenSSL PHP Extension</li>
                        <li><i class="fas fa-check-circle text-primary"></i> ZIP PHP Extension</li>
                        <li><i class="fas fa-check-circle text-primary"></i> PDO PHP Extension</li>
                        <li><i class="fas fa-check-circle text-primary"></i> XML PHP Extension</li>
                        <li><i class="fas fa-check-circle text-primary"></i> JSON PHP Extension</li>
                        <li><i class="fas fa-check-circle text-primary"></i> DOM PHP Extension</li>
                        <li><i class="fas fa-check-circle text-primary"></i> Mbstring PHP Extension</li>
                    </ul>
                </div>

                <!-- Important Notice -->
                <div class="p-3 mb-4" style="background:#f8e9ec; border-left:4px solid #c0392b; border-radius:6px;">
                    <h4 style="color:#c0392b;"><i class="fas fa-triangle-exclamation"></i> Important Notice</h4>
                    <ul>
                        <li>Please check the demo before purchasing.</li>
                        <li>No refunds available after downloading the script.</li>
                        <li>Support available at <strong>https://helpdesk.allinsidemarket.eu</strong> (license key required).</li>
                        <li>Response time can be up to 48 hours depending on timezone.</li>
                    </ul>
                </div>

                <!-- Footer -->
                <div class="text-center mt-4 mb-3">
                    <p>Created by <strong>Allinside Market Codes</strong></p>
                    <p>If you like this project, you can support us by buying a coffee ☕</p>
                </div>
            </div>
        </div>
    </div>

</div>
@stop