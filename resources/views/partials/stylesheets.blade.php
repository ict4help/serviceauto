<link rel="shortcut icon" href="{{ asset('public') }}/favicon.ico" type="image/x-icon">

<link rel="stylesheet" href="{{ url('public/quickadmin/bootstrap-5.2.3-dist/css') }}/bootstrap.min.css"/>

<!-- https://icons.getbootstrap.com/ -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"/>
<!-- <link rel="stylesheet" href="{{ url('quickadmin/css') }}/bootstrap-icons.css"/> -->
<!-- https://github.com/lipis/flag-icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">
<!-- <link rel="stylesheet" href="{{ url('quickadmin/css') }}/flag-icons.min.css"/> -->

<link rel="stylesheet" href="{{ url('public/quickadmin/css') }}/bootstrap-datepicker-1.8.0.css"/>

<link rel="stylesheet" href="{{ url('public/quickadmin/css/reports') }}/2.9.2-semantic.min.css"/>
<link rel="stylesheet" href="{{ url('public/quickadmin/css/reports') }}/2.0.8-css-dataTables.semanticui.css"/>
<link rel="stylesheet" href="{{ url('public/quickadmin/css/reports') }}/3.0.2-css-buttons.semanticui.css"/>

<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.bootstrap5.css"/>

<!-- Flatpickr used for date picker library in calendar appointment page -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style type="text/css">
	a, u {
		  /*Remove the underline for anchors-links*/
      text-decoration: none;
      color: #a8a7a7;
   }

  a:hover {
	    color: grey;
	    /*font-size: 18px;*/
  }

  ul {
	    list-style: none; /*Remove the dot (bullet point) from <li> elements*/
	    padding: 0;
	    margin: 0;
   }

   	#calendar {
		/*max-width: 900px;*/
		margin: 40px auto;
		height: 650px; /* Make sure it has height */
	    z-index: 1;
	    position: relative;
	}

	#modalContainer {
	    position: relative;
	    z-index: 1055; /* Bootstrap modal default is 1055+ */
	}

	/*Add this CSS to Remove Tap Delay on Calendar Date Click when Modal Opens*/
	html {
		touch-action: manipulation;
	}

	/*Make modal-dialog-scrollable. It is already in modal, but seems doesn't apply and we added also here*/
	.modal-body {
	    max-height: 65vh;
	    overflow-y: auto;
	}

</style>