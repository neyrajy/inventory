
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Register Organization | SmartStock AI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        :root {
            --navy: #101b32;
            --navy-light: #1b2944;
            --blue: #3478f6;
            --blue-dark: #2465df;
            --blue-soft: #edf4ff;
            --text: #17243b;
            --muted: #8490a4;
            --border: #e9edf4;
            --background: #f5f7fb;
            --green: #16a36a;
            --red: #df5b65;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        a { text-decoration: none; color: inherit; }

        input, select, textarea, button {
            font: inherit;
        }

        .page {
            min-height: 100vh;
            padding: 35px 20px 55px;
        }

        .container {
            max-width: 1120px;
            margin: auto;
        }

        /* HEADER */

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: linear-gradient(145deg,#478cff,#245bd0);
            color: white;
            font-family: Manrope,sans-serif;
            font-size: 22px;
            font-weight: 800;
            box-shadow: 0 6px 18px rgba(52,120,246,.25);
        }

        .brand-name {
            font-family: Manrope,sans-serif;
            font-size: 17px;
            font-weight: 800;
        }

        .brand-name span { color: var(--blue); }

        .brand-sub {
            font-size: 9px;
            color: var(--muted);
            letter-spacing: 1.2px;
            margin-top: 3px;
        }

        .header-login {
            font-size: 11px;
            color: #647188;
        }

        .header-login a {
            color: var(--blue);
            font-weight: 800;
            margin-left: 5px;
        }

        /* INTRO */

        .intro {
            text-align: center;
            margin-bottom: 30px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--blue);
            background: var(--blue-soft);
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .intro h1 {
            font-family: Manrope,sans-serif;
            font-size: 30px;
            letter-spacing: -1px;
            margin: 15px 0 8px;
        }

        .intro p {
            font-size: 12px;
            color: var(--muted);
            margin: 0;
            line-height: 1.7;
        }

        /* MAIN LAYOUT */

        .registration-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 315px;
            gap: 22px;
            align-items: start;
        }

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(26,43,75,.045);
            overflow: hidden;
        }

        .card-header {
            padding: 21px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .step-icon {
            width: 37px;
            height: 37px;
            display: grid;
            place-items: center;
            background: var(--blue-soft);
            color: var(--blue);
            border-radius: 10px;
        }

        .card-header h3 {
            font-family: Manrope,sans-serif;
            font-size: 13px;
            margin: 0;
            font-weight: 800;
        }

        .card-header p {
            font-size: 10px;
            color: var(--muted);
            margin: 4px 0 0;
        }

        .card-body { padding: 24px; }

        /* FORM */

        .section-heading {
            display: flex;
            align-items: center;
            gap: 9px;
            font-family: Manrope,sans-serif;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .section-heading i { color: var(--blue); }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 10px;
            font-weight: 800;
            color: #536078;
        }

        .required { color: var(--red); }

        .form-control {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            background: white;
            border: 1px solid #dfe5ee;
            border-radius: 9px;
            outline: none;
            color: var(--text);
            font-size: 11px;
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(52,120,246,.1);
        }

        .form-control::placeholder {
            color: #aab3c1;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 85px;
        }

        .form-help {
            color: var(--muted);
            font-size: 9px;
            line-height: 1.5;
        }

        .slug-input {
            display: flex;
            align-items: stretch;
            border: 1px solid #dfe5ee;
            border-radius: 9px;
            overflow: hidden;
        }

        .slug-prefix {
            padding: 12px;
            background: #f5f7fb;
            color: #8793a5;
            font-size: 10px;
            white-space: nowrap;
            border-right: 1px solid var(--border);
        }

        .slug-input input {
            border: none;
            border-radius: 0;
            box-shadow: none !important;
        }

        .divider {
            height: 1px;
            background: var(--border);
            margin: 25px 0;
        }

        /* ORGANIZATION TYPE */

        .type-grid {
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 11px;
        }

        .type-option {
            position: relative;
        }

        .type-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .type-card {
            border: 1px solid #e3e8f0;
            border-radius: 10px;
            padding: 14px 9px;
            text-align: center;
            cursor: pointer;
            transition: .2s;
            display: block;
            height: 100%;
        }

        .type-card i {
            display: block;
            font-size: 20px;
            color: #8090a6;
            margin-bottom: 9px;
        }

        .type-card strong {
            display: block;
            font-size: 10px;
            font-weight: 800;
        }

        .type-card span {
            display: block;
            color: var(--muted);
            font-size: 8px;
            margin-top: 5px;
        }

        .type-option input:checked + .type-card {
            border-color: var(--blue);
            background: var(--blue-soft);
            box-shadow: 0 0 0 2px rgba(52,120,246,.07);
        }

        .type-option input:checked + .type-card i {
            color: var(--blue);
        }

        /* SUBSCRIPTION */

        .packages-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .packages-heading h3 {
            font-family: Manrope,sans-serif;
            font-size: 13px;
            margin: 0;
        }

        .packages-heading span {
            color: var(--muted);
            font-size: 9px;
        }

        .package-list {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 11px;
        }

        .package-option {
            position: relative;
        }

        .package-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .package-card {
            border: 1px solid #e3e8f0;
            border-radius: 11px;
            padding: 15px 12px;
            cursor: pointer;
            transition: .2s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .package-option input:checked + .package-card {
            border: 2px solid var(--blue);
            background: #f6f9ff;
            padding: 14px 11px;
        }

        .package-card:hover {
            border-color: #9dbdff;
        }

        .package-name {
            font-size: 11px;
            font-weight: 800;
        }

        .package-price {
            font-family: Manrope,sans-serif;
            font-size: 19px;
            font-weight: 800;
            margin: 13px 0 3px;
            letter-spacing: -.6px;
        }

        .package-period {
            color: var(--muted);
            font-size: 9px;
        }

        .package-description {
            color: #7c889b;
            font-size: 9px;
            line-height: 1.6;
            margin: 12px 0;
            min-height: 43px;
        }

        .package-features {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 9px;
        }

        .package-features li {
            font-size: 9px;
            color: #536078;
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }

        .package-features i {
            color: var(--green);
            font-size: 9px;
            margin-top: 2px;
        }

        .package-popular {
            font-size: 8px;
            background: var(--blue);
            color: white;
            padding: 4px 7px;
            border-radius: 5px;
            margin-top: 8px;
            width: fit-content;
            font-weight: 800;
        }

        .package-select {
            margin-top: auto;
            padding-top: 15px;
            font-size: 9px;
            color: var(--blue);
            font-weight: 800;
        }

        .package-option input:checked + .package-card .package-select {
            color: var(--green);
        }

        /* SUBMIT */

        .terms {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            color: #68758a;
            font-size: 10px;
            line-height: 1.6;
            margin: 23px 0;
        }

        .terms input {
            margin-top: 2px;
            accent-color: var(--blue);
        }

        .terms a {
            color: var(--blue);
            font-weight: 700;
        }

        .submit-button {
            width: 100%;
            min-height: 48px;
            border: none;
            border-radius: 9px;
            background: var(--blue);
            color: white;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 5px 14px rgba(52,120,246,.18);
            transition: .2s;
        }

        .submit-button:hover {
            background: var(--blue-dark);
            transform: translateY(-1px);
        }

        .submit-button i { margin-left: 8px; }

        /* RIGHT SUMMARY */

        .summary-card {
            padding: 22px;
            position: sticky;
            top: 20px;
        }

        .summary-title {
            font-family: Manrope,sans-serif;
            font-size: 14px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .summary-description {
            font-size: 10px;
            color: var(--muted);
            margin: 0 0 20px;
            line-height: 1.6;
        }

        .summary-plan {
            background: var(--blue-soft);
            border: 1px solid #dce9ff;
            border-radius: 11px;
            padding: 16px;
        }

        .summary-plan-name {
            color: var(--blue);
            font-size: 10px;
            font-weight: 800;
        }

        .summary-price {
            font-family: Manrope,sans-serif;
            font-size: 25px;
            font-weight: 800;
            margin: 8px 0 3px;
        }

        .summary-period {
            font-size: 9px;
            color: #77869b;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 10px;
            color: #68758a;
            margin: 16px 0;
        }

        .summary-line strong {
            color: var(--text);
        }

        .summary-total {
            border-top: 1px solid var(--border);
            padding-top: 15px;
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .summary-total span {
            font-size: 11px;
            font-weight: 800;
        }

        .summary-total strong {
            font-family: Manrope,sans-serif;
            font-size: 19px;
            color: var(--blue);
        }

        .summary-note {
            margin-top: 18px;
            display: flex;
            gap: 9px;
            color: #728197;
            font-size: 9px;
            line-height: 1.6;
        }

        .summary-note i { color: var(--green); }

        .support-box {
            margin-top: 17px;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 13px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .support-box i {
            color: var(--blue);
            font-size: 16px;
        }

        .support-box strong {
            display: block;
            font-size: 10px;
        }

        .support-box span {
            display: block;
            color: var(--muted);
            font-size: 9px;
            margin-top: 4px;
        }

        /* ALERTS */

        .alert {
            padding: 13px 15px;
            border-radius: 9px;
            font-size: 11px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fff0f1;
            border: 1px solid #f5d4d8;
            color: #b83c48;
        }

        .alert-success {
            background: #eaf8f1;
            border: 1px solid #cceedd;
            color: #14784f;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #9aa5b5;
            font-size: 9px;
        }

        @media(max-width: 900px) {
            .registration-layout {
                grid-template-columns: 1fr;
            }

            .summary-card {
                position: static;
            }
        }

        @media(max-width: 600px) {
            .page { padding: 23px 12px 35px; }

            .header { margin-bottom: 28px; }

            .intro h1 { font-size: 23px; }

            .card-body { padding: 17px; }

            .card-header { padding: 17px; }

            .form-grid { grid-template-columns: 1fr; }

            .form-group.full { grid-column: auto; }

            .type-grid { grid-template-columns: repeat(2,1fr); }

            .package-list { grid-template-columns: 1fr; }

            .package-description { min-height: auto; }

            .package-card { padding: 17px; }

            .package-option input:checked + .package-card {
                padding: 16px;
            }

            .header-login { font-size: 10px; }
        }
    </style>
</head>

<body>

<div class="page">

    <div class="container">

        <!-- HEADER -->

        <header class="header">

            <a href="{{ url('/') }}" class="brand">

                <div class="brand-icon">S</div>

                <div>
                    <div class="brand-name">
                        SmartStock <span>AI</span>
                    </div>

                    <div class="brand-sub">
                        INTELLIGENT INVENTORY
                    </div>
                </div>

            </a>

            <div class="header-login">
                Already registered?
                <a href="/">Sign in</a>
            </div>

        </header>


        <!-- INTRO -->

        <div class="intro">

            <div class="eyebrow">
                <i class="fa-solid fa-sparkles"></i>
                GET STARTED WITH SMARTSTOCK AI
            </div>

            <h1>Register your organization</h1>

            <p>
                Create your school or company workspace
                and choose a subscription that works for you.
            </p>

        </div>


        <!-- REGISTRATION -->

        <div class="registration-layout">

            <div class="card">

                <div class="card-header">

                    <div class="step-icon">
                        <i class="fa-solid fa-building"></i>
                    </div>

                    <div>
                        <h3>Organization registration</h3>
                        <p>Enter your organization information below.</p>
                    </div>

                </div>


                <div class="card-body">

                    @if($errors->any())
                        <div class="alert alert-error">
                            <strong>Please review your information.</strong>
                            <ul style="margin:8px 0 0;padding-left:18px">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif


                    <form
                        method="POST"
                        action="{{ route('create.account') }}"
                        id="organizationForm"
                    >

                        @csrf

                        <!-- ORGANIZATION DETAILS -->

                        <div class="section-heading">
                            <i class="fa-solid fa-building"></i>
                            Organization details
                        </div>


                        <div class="form-grid">

                            <div class="form-group full">

                                <label class="form-label">
                                    Organization name <span class="required">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="organizationName"
                                    class="form-control"
                                    placeholder="e.g. Bright Future Academy"
                                    value="{{ old('name') }}"
                                    maxlength="180"
                                    required
                                >

                            </div>


                            <div class="form-group">

                                <label class="form-label">
                                    Organization URL / Slug
                                    <span class="required">*</span>
                                </label>

                                <div class="slug-input">

                                    <span class="slug-prefix">
                                        smartstock.ai/
                                    </span>

                                    <input
                                        type="text"
                                        name="slug"
                                        id="organizationSlug"
                                        class="form-control"
                                        placeholder="bright-future-academy"
                                        value="{{ old('slug') }}"
                                        maxlength="200"
                                        required
                                    >

                                </div>

                                <span class="form-help">
                                    Automatically generated. You can edit it.
                                </span>

                            </div>


                            <div class="form-group">

                                <label class="form-label">
                                    Organization type
                                    <span class="required">*</span>
                                </label>

                                <select
                                    name="organization_type"
                                    id="organizationType"
                                    class="form-control"
                                    required
                                >

                                    <option value="">Select type</option>

                                    <option value="daycare"
                                        @selected(old('organization_type') == 'daycare')>
                                        Daycare
                                    </option>

                                    <option value="nursery"
                                        @selected(old('organization_type') == 'nursery')>
                                        Nursery school
                                    </option>

                                    <option value="primary"
                                        @selected(old('organization_type') == 'primary')>
                                        Primary school
                                    </option>

                                    <option value="secondary"
                                        @selected(old('organization_type') == 'secondary')>
                                        Secondary school
                                    </option>

                                    <option value="college"
                                        @selected(old('organization_type') == 'college')>
                                        College / University
                                    </option>

                                    <option value="school"
                                        @selected(old('organization_type') == 'school')>
                                        Other school
                                    </option>

                                    <option value="company"
                                        @selected(old('organization_type') == 'company')>
                                        Company / Business
                                    </option>

                                    <option value="other"
                                        @selected(old('organization_type', 'other') == 'other')>
                                        Other organization
                                    </option>

                                </select>

                            </div>


                            <div class="form-group">

                                <label class="form-label">
                                    Organization email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="info@example.com"
                                    value="{{ old('email') }}"
                                >

                            </div>


                            <div class="form-group">

                                <label class="form-label">
                                    Phone number
                                </label>

                                <input
                                    type="tel"
                                    name="phone"
                                    class="form-control"
                                    placeholder="+255 7XX XXX XXX"
                                    value="{{ old('phone') }}"
                                    maxlength="40"
                                >

                            </div>


                            <div class="form-group full">

                                <label class="form-label">
                                    Physical address
                                </label>

                                <textarea
                                    name="address"
                                    class="form-control"
                                    placeholder="Street, area, city, region and country..."
                                >{{ old('address') }}</textarea>

                            </div>

                        </div>


                        <div class="divider"></div>

                        <!-- FIRST ADMINISTRATOR ACCOUNT -->

                        <div class="section-heading">
                            <i class="fa-solid fa-user-shield"></i>
                            Administrator account
                        </div>

                        <p class="form-help" style="margin:-8px 0 17px">
                            Create the login account for the person who will manage this organization.
                        </p>

                        <div class="form-grid">

                            <div class="form-group full">
                                <label class="form-label" for="adminName">
                                    Administrator full name <span class="required">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="admin_name"
                                    id="adminName"
                                    class="form-control"
                                    placeholder="e.g. Amina Joseph"
                                    value="{{ old('admin_name') }}"
                                    maxlength="180"
                                    autocomplete="name"
                                    required
                                >
                            </div>

                            <div class="form-group full">
                                <label class="form-label" for="adminEmail">
                                    Admin login email <span class="required">*</span>
                                </label>
                                <input
                                    type="email"
                                    name="admin_email"
                                    id="adminEmail"
                                    class="form-control"
                                    placeholder="admin@example.com"
                                    value="{{ old('admin_email') }}"
                                    maxlength="255"
                                    autocomplete="username"
                                    required
                                >
                                <span class="form-help">This email address will be used to sign in to SmartStock AI.</span>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="adminPassword">
                                    Password <span class="required">*</span>
                                </label>
                                <input
                                    type="password"
                                    name="admin_password"
                                    id="adminPassword"
                                    class="form-control"
                                    placeholder="At least 8 characters"
                                    minlength="8"
                                    autocomplete="new-password"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="adminPasswordConfirmation">
                                    Confirm password <span class="required">*</span>
                                </label>
                                <input
                                    type="password"
                                    name="admin_password_confirmation"
                                    id="adminPasswordConfirmation"
                                    class="form-control"
                                    placeholder="Re-enter password"
                                    minlength="8"
                                    autocomplete="new-password"
                                    required
                                >
                            </div>

                        </div>

                        <div class="divider"></div>


                        <!-- SUBSCRIPTION PACKAGES -->

                        <div class="packages-heading">

                            <h3>
                                <i class="fa-solid fa-cubes"
                                   style="color:var(--blue);margin-right:7px"></i>
                                Choose your subscription
                            </h3>

                            <span>Mock pricing · TZS</span>

                        </div>


                        <div class="package-list">


                            <!-- STARTER -->

                            <div class="package-option">

                                <input
                                    type="radio"
                                    name="subscription_plan"
                                    id="planStarter"
                                    value="starter"
                                    data-price="40000"
                                    @checked(old('subscription_plan', 'starter') == 'starter')
                                    required
                                >

                                <label for="planStarter" class="package-card">

                                    <div class="package-name">Starter</div>

                                    <div class="package-price">
                                        40,000
                                    </div>

                                    <div class="package-period">
                                        TZS / month
                                    </div>

                                    <div class="package-description">
                                        Essential inventory management
                                        for small organizations.
                                    </div>

                                    <ul class="package-features">

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            1 organization
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            1 inventory store
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            Basic stock reports
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            Basic asset tracking
                                        </li>

                                    </ul>

                                    <div class="package-select">
                                        Select Starter
                                    </div>

                                </label>

                            </div>


                            <!-- PROFESSIONAL -->

                            <div class="package-option">

                                <input
                                    type="radio"
                                    name="subscription_plan"
                                    id="planProfessional"
                                    value="professional"
                                    data-price="100000"
                                    @checked(old('subscription_plan') == 'professional')
                                >

                                <label for="planProfessional" class="package-card">

                                    <div class="package-name">
                                        Professional
                                    </div>

                                    <span class="package-popular">
                                        MOST POPULAR
                                    </span>

                                    <div class="package-price">
                                        100,000
                                    </div>

                                    <div class="package-period">
                                        TZS / month
                                    </div>

                                    <div class="package-description">
                                        Advanced inventory and
                                        intelligent management.
                                    </div>

                                    <ul class="package-features">

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            Multiple stores
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            Advanced reports
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            Procurement management
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            AI stock insights
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            Asset management
                                        </li>

                                    </ul>

                                    <div class="package-select">
                                        Select Professional
                                    </div>

                                </label>

                            </div>


                            <!-- ENTERPRISE -->

                            <div class="package-option">

                                <input
                                    type="radio"
                                    name="subscription_plan"
                                    id="planEnterprise"
                                    value="enterprise"
                                    data-price="250000"
                                    @checked(old('subscription_plan') == 'enterprise')
                                >

                                <label for="planEnterprise" class="package-card">

                                    <div class="package-name">
                                        Enterprise
                                    </div>

                                    <div class="package-price">
                                        250,000+
                                    </div>

                                    <div class="package-period">
                                        TZS / month
                                    </div>

                                    <div class="package-description">
                                        Complete solution for large
                                        institutions and school groups.
                                    </div>

                                    <ul class="package-features">

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            Multiple campuses
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            Advanced AI analytics
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            Multi-branch reports
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            Priority support
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            Custom integrations
                                        </li>

                                    </ul>

                                    <div class="package-select">
                                        Select Enterprise
                                    </div>

                                </label>

                            </div>

                        </div>


                        <!-- TERMS -->

                        <label class="terms">

                            <input
                                type="checkbox"
                                name="terms"
                                value="1"
                                required
                            >

                            <span>
                                I agree to the
                                <a href="#">Terms of Service</a>
                                and
                                <a href="#">Privacy Policy</a>
                                of SmartStock AI.
                            </span>

                        </label>


                        <!-- SUBMIT -->

                        <button type="submit" class="submit-button">

                            Create organization account

                            <i class="fa-solid fa-arrow-right"></i>

                        </button>

                    </form>

                </div>

            </div>


            <!-- SUBSCRIPTION SUMMARY -->

            <aside>

                <div class="card summary-card">

                    <h3 class="summary-title">
                        Subscription summary
                    </h3>

                    <p class="summary-description">
                        Review your selected package before
                        registering your organization.
                    </p>


                    <div class="summary-plan">

                        <div class="summary-plan-name"
                             id="summaryPlanName">
                            STARTER PLAN
                        </div>

                        <div class="summary-price"
                             id="summaryPrice">
                            TZS 40,000
                        </div>

                        <div class="summary-period">
                            Billed monthly
                        </div>

                    </div>


                    <div class="summary-line">
                        <span>Subscription</span>
                        <strong id="summarySubscription">
                            Starter
                        </strong>
                    </div>

                    <div class="summary-line">
                        <span>Billing cycle</span>
                        <strong>Monthly</strong>
                    </div>

                    <div class="summary-line">
                        <span>Setup fee</span>
                        <strong>TZS 0</strong>
                    </div>


                    <div class="summary-total">

                        <span>Monthly total</span>

                        <strong id="summaryTotal">
                            40,000
                        </strong>

                    </div>


                    <div class="summary-note">

                        <i class="fa-solid fa-shield-halved"></i>

                        <span>
                            Your organization information is
                            securely registered. Package pricing
                            is illustrative and subject to confirmation.
                        </span>

                    </div>


                </div>


                <div class="support-box">

                    <i class="fa-solid fa-headset"></i>

                    <div>
                        <strong>Need assistance?</strong>
                        <span>Contact our support team for help.</span>
                    </div>

                </div>

            </aside>

        </div>


        <footer class="footer">

            SmartStock AI · Intelligent Inventory Management

            <br>

            © {{ date('Y') }} All rights reserved.

        </footer>

    </div>

</div>


<script>

    // Automatically generate organization slug

    const organizationName = document.getElementById('organizationName');
    const organizationSlug = document.getElementById('organizationSlug');

    let slugManuallyEdited = organizationSlug.value !== '';

    organizationSlug.addEventListener('input', function () {
        slugManuallyEdited = true;
    });

    organizationName.addEventListener('input', function () {

        if (slugManuallyEdited) return;

        organizationSlug.value = this.value
            .toLowerCase()
            .trim()
            .normalize('NFKD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '')
            .slice(0, 200);

    });


    // Subscription package selection

    const packages = {
        starter: {
            name: 'Starter',
            price: 40000
        },

        professional: {
            name: 'Professional',
            price: 100000
        },

        enterprise: {
            name: 'Enterprise',
            price: 250000
        }
    };


    const formatCurrency = value =>
        new Intl.NumberFormat('en-TZ').format(value);


    function updatePackageSummary() {

        const selected = document.querySelector(
            'input[name="subscription_plan"]:checked'
        );

        if (!selected) return;

        const plan = packages[selected.value];

        if (!plan) return;

        document.getElementById('summaryPlanName').textContent =
            plan.name.toUpperCase() + ' PLAN';

        document.getElementById('summaryPrice').textContent =
            'TZS ' + formatCurrency(plan.price);

        document.getElementById('summarySubscription').textContent =
            plan.name;

        document.getElementById('summaryTotal').textContent =
            formatCurrency(plan.price);

    }


    document.querySelectorAll(
        'input[name="subscription_plan"]'
    ).forEach(input => {

        input.addEventListener('change', updatePackageSummary);

    });


    updatePackageSummary();

</script>

</body>
</html>
