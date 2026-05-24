<!DOCTYPE html>

<html class="light" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>TECHSP | Home</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&amp;family=JetBrains+Mono:wght@400;700&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .neo-brutal-shadow {
            box-shadow: 8px 8px 0px 0px rgba(64, 105, 242, 1);
        }

        .neo-brutal-shadow-sm {
            box-shadow: 4px 4px 0px 0px rgba(64, 105, 242, 1);
        }

        /* New Organic & Glassmorphic Utilities */
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .blob {
            position: absolute;
            z-index: -1;
            filter: blur(60px);
            opacity: 0.4;
            border-radius: 50%;
            animation: float 20s infinite alternate;
        }

        @keyframes float {
            0% {
                transform: translate(0, 0) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }

            100% {
                transform: translate(0, 0) scale(1);
            }
        }

        .wave-bg {
            background-image: radial-gradient(circle at 20% 30%, #e0e7ff 0%, transparent 40%),
                radial-gradient(circle at 80% 70%, #d1f5ff 0%, transparent 40%);
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary-fixed-dim": "#4cd7f6",
                        "surface-dim": "#d2d9f4",
                        "on-primary-fixed-variant": "#004395",
                        "tertiary-fixed-dim": "#b7c4ff",
                        "background": "#faf8ff",
                        "on-secondary": "#ffffff",
                        "surface-container-high": "#e2e7ff",
                        "surface-tint": "#005ac2",
                        "on-tertiary-fixed-variant": "#0039b5",
                        "surface-variant": "#dae2fd",
                        "inverse-surface": "#283044",
                        "tertiary-fixed": "#dce1ff",
                        "tertiary-container": "#4069f2",
                        "on-surface": "#131b2e",
                        "surface-container-highest": "#dae2fd",
                        "surface-container-low": "#f2f3ff",
                        "outline-variant": "#c2c6d6",
                        "on-tertiary": "#ffffff",
                        "error-container": "#ffdad6",
                        "surface-container-lowest": "#ffffff",
                        "outline": "#727785",
                        "on-secondary-fixed": "#001f26",
                        "on-background": "#131b2e",
                        "primary": "#0058be",
                        "on-primary-fixed": "#001a42",
                        "on-secondary-container": "#006172",
                        "surface-bright": "#faf8ff",
                        "on-surface-variant": "#424754",
                        "on-tertiary-fixed": "#001551",
                        "on-primary": "#ffffff",
                        "secondary-container": "#57dffe",
                        "on-secondary-fixed-variant": "#004e5c",
                        "primary-fixed": "#d8e2ff",
                        "on-error": "#ffffff",
                        "primary-fixed-dim": "#adc6ff",
                        "inverse-primary": "#adc6ff",
                        "secondary-fixed": "#acedff",
                        "primary-container": "#2170e4",
                        "on-primary-container": "#fefcff",
                        "inverse-on-surface": "#eef0ff",
                        "tertiary": "#1d4ed8",
                        "on-error-container": "#93000a",
                        "surface-container": "#eaedff",
                        "surface": "#faf8ff",
                        "on-tertiary-container": "#fffbff",
                        "error": "#ba1a1a",
                        "secondary": "#00687a"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "1rem",
                        "2xl": "2rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-desktop": "64px",
                        "unit": "4px",
                        "margin-mobile": "20px",
                        "stack-sm": "8px",
                        "gutter": "24px",
                        "stack-md": "16px",
                        "stack-lg": "32px"
                    },
                    "fontFamily": {
                        "display": ["Space Grotesk"],
                        "headline-lg": ["Space Grotesk"],
                        "headline-lg-mobile": ["Space Grotesk"],
                        "body-lg": ["JetBrains Mono"],
                        "body-md": ["JetBrains Mono"],
                        "headline-md": ["Space Grotesk"],
                        "label-sm": ["JetBrains Mono"]
                    },
                    "fontSize": {
                        "display": ["64px", {
                            "lineHeight": "1.1",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "headline-lg": ["40px", {
                            "lineHeight": "1.2",
                            "fontWeight": "700"
                        }],
                        "headline-lg-mobile": ["32px", {
                            "lineHeight": "1.2",
                            "fontWeight": "700"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "1.6",
                            "fontWeight": "400"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "1.6",
                            "fontWeight": "400"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "1.3",
                            "fontWeight": "600"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "1.0",
                            "fontWeight": "700"
                        }]
                    }
                },
            },
        }
    </script>
</head>

<body <?php body_class("bg-background text-on-surface font-body-md overflow-x-hidden wave-bg"); ?>>