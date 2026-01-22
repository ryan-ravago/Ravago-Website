<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers - Lifting & Transport Solutions</title>
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #2f2f2f;
            color: white;
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Header Styles */
        header {
            background-color: #1e1e1e;
            padding: 4rem 2rem;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        header h1 {
            font-size: 4rem;
            color: #F1C40F;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        header p {
            font-size: 1.3rem;
            color: #ddd;
            margin-top: 1rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Section Styles */
        section {
            padding: 5rem 2rem;
            text-align: center;
        }

        section h2 {
            font-size: 3rem;
            color: #F1C40F;
            margin-bottom: 2rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        section p {
            font-size: 1.3rem;
            color: #ddd;
            margin-bottom: 3rem;
            max-width: 1000px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Current Opportunities Styles */
        .opportunities {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
        }

        .opportunity {
            background-color: #444;
            padding: 2rem;
            width: 45%;
            max-width: 450px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .opportunity:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.6);
        }

        .opportunity h3 {
            font-size: 2.2rem;
            color: #F1C40F;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .opportunity ul {
            list-style: none;
            padding-left: 0;
            font-size: 1.1rem;
            color: #ddd;
            margin-bottom: 1.5rem;
        }

        .opportunity li {
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        /* Contact Styles */
        .contact {
            background-color: #222;
            padding: 3rem 2rem;
            margin-top: 4rem;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
        }

        .contact p {
            font-size: 1.5rem;
            color: #ddd;
            margin-bottom: 1rem;
        }

        .contact a {
            color: #F1C40F;
            font-size: 1.8rem;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .contact a:hover {
            color: #e67e22;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .opportunity {
                width: 90%;
            }
        }

        @media (max-width: 480px) {
            header h1 {
                font-size: 3rem;
            }

            section h2 {
                font-size: 2.5rem;
            }

            .contact a {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>

    <!-- Header Section -->
    <header>
        <h1>Careers</h1>
        <p>Join our team of dedicated professionals who keep the world moving. As a leading provider of lifting and transport solutions, we're always looking for talented individuals who share our commitment to safety, innovation, and customer service.</p>
    </header>

    <!-- Current Opportunities Section -->
    <section>
        <h2>Current Opportunities</h2>
        <p>We are currently hiring for the following positions. If you are passionate about making a difference in the world of heavy lifting, transportation, and logistics, we encourage you to apply.</p>

        <!-- Skilled Positions -->
        <div class="opportunities">
            <div class="opportunity">
                <h3>Skilled Positions</h3>
                <ul>
                    <li>Crane Operators</li>
                    <li>Heavy Equipment Technicians</li>
                    <li>Transport Specialists</li>
                    <li>Rigging Experts</li>
                    <li>Project Supervisors</li>
                </ul>
            </div>

            <!-- Office Positions -->
            <div class="opportunity">
                <h3>Office Positions</h3>
                <ul>
                    <li>Logistics Coordinators</li>
                    <li>Customer Service Representatives</li>
                    <li>Project Estimators</li>
                    <li>Administrative Assistants</li>
                    <li>Safety Compliance Specialists</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact">
        <p>Interested applicants may send their CV to:</p>
        <p><a href="mailto:hr.recruitment@ravago.com.ph">hr.recruitment@ravago.com.ph</a></p>
    </section>

</body>

</html>