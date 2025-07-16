<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 10px;
        margin: 0;
        padding: 0;
        /*background-color: #f9f9f9;*/
    }

    .invoice-container {
        width: 100%;
        /*margin: 10px auto;*/
        background: #fff;
        /*border-radius: 8px;*/
        /*box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);*/
        /*padding: 10px;*/
    }

    .top {
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        color: #333;
    }

    .logo-absolute {
        position: absolute;
        top: 0.5px;
        /*bottom: 20px;*/
        left: 20px;
        height: 60px;
        width: 60px;
        border-radius: 50%;
    }

    .toptext {
        text-align: center;
        padding-left: 100px;
        font-size: 10px;
        font-style: italic;
        color: #333;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        /*margin-bottom: 20px;*/
    }
    .header .logo {
        font-size: 24px;
        font-weight: bold;
        color: #333;
    }
    .header .invoice-details {
        text-align: center;
        padding: 10px;
    }
    .section {
        text-align: left;
        font-size: 10px;
        min-height: 10px;
        word-wrap: break-word;
        /*margin-bottom: 5px;*/
        line-height: 0.5;
    }
    .section h2 {
        font-size: 14px;
        color: #555;
        /*line-height: 1.8;*/
    }
    .section h3 {
        font-size: 10px;
        color: #555;
        /*line-height: 0.2px;*/
    }
    .table_th_col1 {
        width: 35%;
        border-collapse: collapse;
        word-wrap: break-word;
    }
    .table_th_col2 {
        /*width: 20%;*/
        border-collapse: collapse;
        word-wrap: break-word;
    }
    .table_th_col3 {
        width: auto;
        border-collapse: collapse;
        word-wrap: break-word;
    }
    .details-table {
        width: 100%;
        border-collapse: collapse;
    }
    .details-table th, .details-table td {
        padding: 8px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }
    .details-table th {
        background-color: #f2f2f2;
    }
    .details-table td {
        font-size: 10px;
        min-height: 10px;
        padding: 2px 4px;
        line-height: 1.2;
        white-space: normal; /* allow wrapping */
        word-break: break-word; /* break long words */
        max-width: 220px; /* approx. 30 characters width */
    }
    .summary {
        text-align: right;
        margin-top: 20px;
    }
    .summary .total {
        font-size: 12px;
        font-weight: bold;
        color: #333;
    }
    .footer {
        position: fixed;
        bottom: -0px;
        left: 0;
        width: 100%;
        text-align: left;
        font-size: 10px;
        color: gray;
    }
    br:after {
        /*border: 1px none black;
        border-bottom-style: dashed;*/
        content: "";
        padding: 0 6px 0;
    }
</style>