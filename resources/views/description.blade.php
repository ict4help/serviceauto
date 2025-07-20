@extends('layouts.app')

@section('content')

<title>{{ __('general.Description') }}</title>

<div class="shadow p-2 text-start px-4"> 

    <div class="text-left fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-person-lines-fill"></i> {{ __('general.Description')}}</b>
    </div><hr>

    <div class="container p-4">
        <div class="row gx-5">
            <div class="col">
                <strong>Manage appointments, vehicles, services, expenses and monitor them in real time with our intuitive application.</strong>
                <ul><li>Build on Laravel 12 Framework, PHP 8.2.26 and MySQL 9.1.0</li><li>Full Source Code Included</li><li>Credentials to log in - admin@admin.com/admin123456</li><li><a href="https://helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a></li></li><li><a href="https://serviceautodemo.allinsidemarket.eu/public/documentation" target="_blank">Documentation</a></li><li><a href="https://youtu.be/tIaYPyiQZhU" target="_blank">Video Documentation</a></li></ul>

                <hr>

                <h3>Demo</h3>

                <p>
                    <a href="{{url('https://serviceautodemo.allinsidemarket.eu')}}" target="_blank">Check our Demo</a>
                </p>

                <h3>Description</h3>

                <p>
                    <!-- <a href="{{url('description')}}" target="_blank">Check our Description</a> -->
                    <a href="{{url('https://serviceautodemo.allinsidemarket.eu/public/description')}}" target="_blank">Check our Description</a>
                </p>

                <h3>Features</h3>
                <hr>
                <ul>
                    <li><strong>Home</strong> – Provides an overview of your cars, expenses... in a user-friendly interface.</li>
                    <li><strong>Settings</strong> – Allows admin to customize system preferences.</li>
                    <li><strong>Appointments</strong> – Manage service appointments.</li>
                    <li><strong>Services</strong> – Manage your car services.</li>
                    <li><strong>Vehicle</strong> – Manage your car.</li>
                    <li><strong>Company</strong> – Provide details of your company.</li>
                    <li><strong>Mechanics</strong> – Manage your company mechanics.</li>
                    <li><strong>Clients</strong> – Manage the clients.</li>
                    <li><strong>Vendor</strong> – Manage the vendors.</li>
                    <li><strong>Users</strong> – Manage the users.</li>
                    <li><strong>UsersAction</strong> – Overview of user activity.</li>
                    <li><strong>Invoices</strong> – Manage the invoices.</li>
                    <li><strong>Items</strong> – Manage the items.</li>
                    <li><strong>License</strong> – Manage the license app.</li>
                    <li><strong>Update</strong> – Manage the app updates.</li>
                    <li><strong>Cron Job</strong> – Setup a Cron Job to cleanup logs and execute app commands (Cache, Language, Cockie, View, Route clear and Dump-Autoload.</li>
                </ul>

                <hr>

                <h3><strong data-start="75" data-end="95">Important Notice</strong></h3><p data-start="99" data-end="545">✔ We highly recommend reviewing the demo before completing your purchase.<br data-start="172" data-end="175">✔ Due to the nature of digital products, refunds are not possible after download.<br data-start="256" data-end="259">✔ Need assistance? Contact us at <strong data-start="292" data-end="351"><a data-start="294" data-end="349" rel="noopener">https://helpdesk.allinsidemarket.eu</a></strong> with your license key.<br data-start="375" data-end="378">✔ Support inquiries may take up to <strong data-start="493" data-end="505">48 hours</strong> due time zone differences.</p>

                <p>Please check our video on <a href="https://youtu.be/tIaYPyiQZhU" target="_blank">ServiceAutoVideo</a></p>
                <p>Check the <a href="https://serviceautodemo.allinsidemarket.eu" target="_blank">DEMO</a></p>
                <p>You can thank to <a href="https://allinsidemarket.eu" target="_blank">Allinside Market Codes</a></p>
                <p>You can buy me a coffee <a href="https://buymeacoffee.com/allinside" target="_blank">Allinside</a></p><a href="https://buymeacoffee.com/allinside/extras" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;" ></a>
            </div>
        </div>
    </div>

</div>
@stop