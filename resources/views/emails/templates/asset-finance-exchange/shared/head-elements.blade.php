<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', 'Helvetica', 'Arial', 'Verdana', sans-serif;
        color: black;
        font-size:15px;
    }

    .background {
        padding: 30px;
    }

    .background::before {
        content: '';
        z-index: -1;
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0; 
        background: url('https://nodifi.cloud/assets/img/afx-background-graphic.png');
        background-repeat: repeat;
        opacity: 0.2;
    }

    .content-wrapper {
        margin: auto;
        width: 500px;
        height: auto;
        border-top: solid 6px #031110;
        border-radius: 8px;
        box-shadow: 0px 12px 32px -6px rgba(0, 0, 0, 0.16);
        background: #ffffff;
        padding-top: 64px;
        padding-bottom: 60px;
        padding-left: 48px;
        padding-right: 48px;
        gap: 40px;
        display: block;
    }

    .image {
        width:200px;
    }

    .box {
        margin-top: 12px;
        margin-bottom: 12px;
    }

    h3 {
        font-size: 24px;
        font-weight: 600;
        line-height: 28px;
        font-family: 'Inter', 'Helvetica', 'Arial', 'Verdana', sans-serif;
        font-style: normal;
    }

    p {
        font-family: 'Inter', 'Helvetica', 'Arial', 'Verdana', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: 24px;
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;

        &.link {
            opacity: 60%;
        }

        &.small {
            font-size: 12px;
            line-height: 18px;
        }

        &.bold {
            font-weight: 600;
        }
    }

    .button {
        font-size:14px;
        width: 167px;
        height: 31px;
        padding-top: 15px;
        margin-top: 15px;
        margin-bottom: 15px;
        font-family: 'Inter', 'Helvetica', 'Arial', 'Verdana', sans-serif;
        font-weight:bold;
        color:#52BC77;
        text-decoration:none;
        border-radius:6px;
        display:inline-block;
        background-color:#031110;
        text-align: center;
    }

    a {
        &.no-decoration {
            text-decoration: none;
            color: black;
            opacity: 60%;
        }
    }

    .footer {
        opacity: 60%;
        margin-top: 30px;
        font-size: 14px;
        font-weight: 400;
        line-height: 24px;
    }    
</style>
