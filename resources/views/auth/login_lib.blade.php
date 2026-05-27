<style>
    :root {
        --bg-dark: #1a2e1a;
        --bg-stripe: #152415;
        --gold-primary: #b89d5f;
        /* Màu vàng đồng đặc trưng quân đội */
        --gold-dim: #8a7645;
        --text-label: #a1a892;
        --input-bg: #121d12;
        --border-color: #2a3d2a;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    }

    :root {
        --bg-dark: #0f172a;
    }

    body {
        margin: 0;
        min-height: 100vh;

        display: flex;
        justify-content: center;
        align-items: center;

        font-family: 'Segoe UI', sans-serif;
        color: white;

        /* BACKGROUND CHUẨN */
        background:
            linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.75)),
            /* overlay */
            url('back/image.png') no-repeat center center;

        background-size: cover;
        /* QUAN TRỌNG */
        background-attachment: fixed;
        /* PC đẹp hơn */
    }

    .login-container {
        width: 100%;
        max-width: 450px;
        text-align: center;
    }

    /* Header Styles */
    .header-section {
        margin-bottom: 40px;
    }

    .logo-box {
        width: 80px;
        height: 80px;
        border: 1px solid var(--gold-dim);
        margin: 0 auto 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: rgba(184, 157, 95, 0.05);
    }

    .logo-box i {
        font-size: 40px;
        color: var(--gold-primary);
    }

    .main-title {
        font-size: 2.5rem;
        letter-spacing: 4px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #ffffff;
    }

    .sub-title {
        font-size: 0.75rem;
        letter-spacing: 2px;
        color: var(--text-label);
        opacity: 0.8;
    }

    /* Card Styles */
    .login-card {
        background: rgba(22, 33, 22, 0.8);
        border: 1px solid var(--border-color);
        padding: 40px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
    }

    .input-group {
        text-align: left;
        margin-bottom: 25px;
    }

    .input-group label {
        display: block;
        font-size: 0.85rem;
        color: var(--gold-primary);
        margin-bottom: 10px;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-wrapper i {
        position: absolute;
        left: 15px;
        color: var(--text-label);
        font-size: 0.9rem;
    }

    .input-wrapper input {
        width: 100%;
        background: var(--input-bg);
        border: 1px solid var(--border-color);
        padding: 15px 15px 15px 45px;
        color: #e0e0e0;
        font-size: 1rem;
        outline: none;
        transition: border 0.3s;
    }

    .input-wrapper input:focus {
        border-color: var(--gold-dim);
    }

    .input-wrapper input::placeholder {
        color: #3d4f3d;
    }

    /* Button Styles */
    .btn-authenticate {
        width: 100%;
        background: var(--gold-primary);
        border: none;
        padding: 15px;
        font-weight: 700;
        letter-spacing: 2px;
        cursor: pointer;
        margin-top: 10px;
        transition: background 0.3s;
        color: #1a2e1a;
        /* Chữ tối trên nền sáng */
    }

    .btn-authenticate:hover {
        background: #d4c590;
    }

    /* Footer Styles */
    .footer-text {
        margin-top: 30px;
        font-size: 0.7rem;
        color: var(--text-label);
        letter-spacing: 1px;
        opacity: 0.6;
    }
</style>
