@extends('layouts.app')

@section('content')

<title>{{ __('general.Documentation') }}</title>

<div class="shadow p-2 text-start px-4">

	<div class="text-left fs-4" style="margin-left: 90px;">
		<b><i class="bi bi-person-lines-fill"></i> {{ __('general.Documentation')}}</b>
	</div><hr>

	<div class="container p-4">
		<div class="row gx-5">
			<div class="col-sm-3 col-md-3">
				<div>
					<a class="list-group-item-action" href="#list-item-0">Introduction</a><hr>
					<p><a class="list-group-item-action" href="#list-item-1">Changelog</a></p>
					<p><a class="list-group-item-action" href="#list-item-2">Installation</a></p>
					<p><a class="list-group-item-action" href="#list-item-3">Server Requirements</a></p><hr>
					<p><a class="list-group-item-action" href="#list-item-4">Purchase Code</a></p>
					<p><a class="list-group-item-action" href="#list-item-5">License</a></p>
					<p><a class="list-group-item-action" href="#list-item-6">Site & DB & Email Configuration</a></p><hr>
					<p><a class="list-group-item-action" href="#list-item-7">Developer Guide</a></p>
					<p><a class="list-group-item-action" href="#list-item-8">Setting</a></p>
				</div>
			</div>

			<div class="col-sm-9 col-md-9">
				<div data-bs-spy="scroll" data-bs-target="#list-documentation" data-bs-smooth-scroll="true" class="scrollspy-example scrollit" tabindex="0">
					<h4 id="list-item-0">Introduction</h4>
					<ul>
						<li>Manage appointments, vehicles, services, expenses and monitor them in real time with our intuitive application.</li>
						<li>Build on Laravel 10 Framework, PHP 8.2.26 and MySQL 9.1.0</li>
						<li>Credentials to log in - admin@admin.com/admin123456</li>
						<li><a href="https://helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a></li>
						<li><a href="https://serviceautodemo.allinsidemarket.eu/public/documentation" target="_blank">Documentation</a></li>
						<li><a href="https://youtu.be/tIaYPyiQZhU" target="_blank">Video Documentation</a></li>
					</ul>
					<h4 id="list-item-1">Changelog</h4>
						<ul>Release application: 2.1.0
						</ul>
					<h4 id="list-item-2">Installation</h4>
					<ul>
						<li>Upload the serviceauto_market.zip and unzip it on your server, then download the composer and install it <a href="https://getcomposer.org/download/" target="_blank" rel="noreferrer">Composer Download</a></li>
						<li>Download the DB (WAMP, LAMP, XAMP) on your server and follow the installation process provided by the DB vendor.</li>
						<li> Open the DB  and create a table and a user named as you wish then give the user access to the DB.</li>          
						<li>Type in the browser your domain name "http://example.com/public" and follow the installation steps filling the DB name, user, password then log in with the default Admin credentials and you will reach the Home page. If you have redirects on server (e.g. on cPanel) to redirect to  "http://example.com/public" then on browser type only "http://example.com"</li>
						<li><i>The serviceauto_market.sql file is for DB disaster purpose only and contain the default settings of the app (from scratch - only the users and settings tables contain data, the other no). Import this file on the DB only in case of DB disaster and want to avoid the installation process.</i></li>
						For any help, please do not hesitate to contact us <a href="https://helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a>
					</ul>
					<h4 id="list-item-3">Server Requirements</h4>
					<ul>PHP >= 8.2.0<br>
						cURL PHP Extension<br>
						OpenSSL PHP Extension<br>
						ZIP PHP Extension<br>
						PDO PHP Extension<br>
						XML PHP Extension<br>
						JSON PHP Extension<br>
						DOM PHP Extension<br>
						Mbstring PHP Extension<br>
					</ul>
					<h4 id="list-item-4">Purchase Code</h4>
					<ul>
						Fill up the code (license code) under Settings Menu
					</ul>
					<ul>
						<input type="text" class="form-control" value="XXXXXXXXXXXXXXXXXXXXX" disabled> The license code will be provided by Us or other Vendors after purchase. For any help, please do not hesitate to contact us <a href="https://helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a>
					</ul>
					<h4 id="list-item-5">License</h4>
					<ul>There are two types of licenses available:
						<li><strong>Regular License:</strong></li>
						<li>For software updates use in a single end product where end user is charged for.</li>
						<li><strong>Support License:</strong></li>
						<li>For software updates and support use in a single end product where end user is charged for an yearly renewal.</li>
						<li>
							<strong>
								<div class="warning custom-block">
									<p class="custom-block-title">Warning</p>
								</div>
							</strong>
						One license is valid for one client or end user (personal or company). If you intend to redistribute the software, you must purchase the application and install it on Premise Server. For any help, please do not hesitate to contact us <a href="https://helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a></li>
					</ul>
					<h4 id="list-item-6">Site & DB & Email Configuration</h4>
					<ul>Update the .env file with the App name, Timezone data
						<div class="card bg-tertiar p-2">
							APP_NAME=PMS (change with any name)<br>
							APP_ENV=local (leave like this "locale")<br>
							APP_KEY=base64:2CC5R8QbDUtVr3X1TVDg9Js4fxsRhN8IHWkt/Kxe9L8= (change it in Settings-Commands-KeyGenerate)<br>
							APP_DEBUG=true (change to "true" or "false" to see the errors in browser)<br>
							APP_TIMEZONE=UTC (change to your location timezone e.g. Europe/London )<br>
							APP_URL=http://localhost (leave like this "localhost")<br>
						</div>For any help, please do not hesitate to contact us <a href="https:/helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a>
					</ul>
					<ul>Update the .env file with the server DB data
						<div class="card bg-tertiar p-2">
							DB_CONNECTION=mysql<br>
							DB_HOST=127.0.0.1<br>
							DB_PORT=3306<br>
							DB_DATABASE=<br>
							DB_USERNAME=<br>
						</div>For any help, please do not hesitate to contact us <a href="https:/helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a>
					</ul>
					<ul>Update the .env file with the email data
						<div class="card bg-tertiar p-2">
							MAIL_MAILER=smtp<br>
							MAIL_HOST=127.0.0.1<br>
							MAIL_PORT=(e.g. 25, 587, 465, 2525...)<br>
							MAIL_USERNAME=<br>
							MAIL_PASSWORD=<br>
							MAIL_ENCRYPTION=yes/null (type "yes" or "null")<br> 
							MAIL_FROM_ADDRESS="hello@example.com" (change to your email address server)<br>
							MAIL_FROM_NAME="${APP_NAME}"<br>
						</div>For any help, please do not hesitate to contact us <a href="https:/helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a>
					</ul>
					<h4 id="list-item-7">Developer Guide</h4>
					<ul>We provide a guide to execute some artisan command under application Settings.
						<!-- <input type="text" class="form-control" value="Cache Clear | Config Clear | Composer Dump-Autoload | Route Clear" disabled> -->
						<div class="card bg-tertiar p-2">
							Cache Clear | Config Clear | Composer Dump-Autoload | Route Clear...
						</div>For any help, please do not hesitate to contact us <a href="https:/helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a>
					</ul>
					<h4 id="list-item-8">Setting</h4>
					<ul>
						Allows Admins to customize system preferences.
					</ul>
				</div>
			</div>
		</div>
	</div>

</div>
@stop