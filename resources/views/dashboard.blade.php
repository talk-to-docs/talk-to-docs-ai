<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Talk To Docs</title>
    <style>
        :root {
            --bg: #eef2f6;
            --panel: #ffffff;
            --line: #e5e7eb;
            --text: #111827;
            --muted: #6b7280;
            --accent: #1d4ed8;
            --accent-soft: #dbeafe;
            --sidebar: #0f172a;
            --topbar-h: 60px;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
        }

        body {
            margin: 0;
            overflow: hidden;
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            height: var(--topbar-h);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            background: #0b1220;
            color: #f8fafc;
            border-bottom: 1px solid #1e293b;
        }

        .topbar strong {
            font-size: 18px;
            letter-spacing: 0.01em;
        }

        .topbar span {
            color: #94a3b8;
            font-size: 13px;
        }

        .app {
            display: grid;
            grid-template-columns: 280px minmax(0, 1fr) 340px;
            height: calc(100vh - var(--topbar-h));
            overflow: hidden;
        }

        .sidebar {
            background: var(--sidebar);
            color: #e5e7eb;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            min-height: 0;
            overflow: hidden;
        }

        .sidebar-label,
        .muted,
        .doc-item span {
            color: #94a3b8;
            font-size: 12px;
        }

        .sidebar-label {
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .upload {
            display: grid;
            gap: 10px;
            padding: 12px;
            border: 1px solid #1e293b;
            border-radius: 12px;
            background: #111827;
        }

        .upload label {
            display: grid;
            gap: 8px;
            font-size: 13px;
        }

        .upload input[type="file"] {
            width: 100%;
            color: #cbd5e1;
            font-size: 12px;
        }

        .upload button,
        .chunk-actions button,
        .composer button {
            background: var(--accent);
            color: white;
            border: 0;
            border-radius: 8px;
            padding: 9px 14px;
            cursor: pointer;
            font-weight: 600;
        }

        button:disabled,
        input:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .doc-list {
            flex: 1;
            min-height: 0;
            overflow: auto;
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding-right: 4px;
        }

        .doc-item {
            border: 1px solid #1e293b;
            border-radius: 12px;
            padding: 10px 12px;
            background: #111827;
        }

        .doc-item.active {
            border-color: #60a5fa;
            background: #1e293b;
        }

        .doc-item a {
            color: inherit;
            text-decoration: none;
            display: grid;
            gap: 4px;
        }

        .doc-item strong {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .link-danger {
            background: none;
            border: 0;
            color: #fca5a5;
            padding: 6px 0 0;
            cursor: pointer;
        }

        .main-column,
        .chat-pane,
        .chunks-pane {
            background: var(--panel);
            display: flex;
            flex-direction: column;
            min-height: 0;
            height: 100%;
            overflow: hidden;
        }

        .chunks-pane {
            border-left: 1px solid var(--line);
        }

        .pane-header {
            flex-shrink: 0;
            padding: 16px 20px;
            border-bottom: 1px solid var(--line);
            background: #fff;
        }

        .pane-header h2 {
            margin: 0 0 4px;
            font-size: 16px;
        }

        .pane-header p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .flash {
            flex-shrink: 0;
            margin: 12px 20px 0;
            padding: 10px 12px;
            border-radius: 8px;
        }

        .status {
            background: #ecfdf5;
            color: #065f46;
        }

        .error {
            background: #fef2f2;
            color: #991b1b;
        }

        .messages,
        .chunk-list {
            flex: 1;
            min-height: 0;
            overflow: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .messages {
            background: #f8fafc;
        }

        .bubble {
            max-width: 78%;
            padding: 10px 13px;
            border-radius: 14px;
            line-height: 1.5;
            white-space: pre-wrap;
            box-shadow: 0 1px 1px rgba(15, 23, 42, 0.04);
        }

        .bubble.user {
            align-self: flex-end;
            background: var(--accent-soft);
        }

        .bubble.assistant {
            align-self: flex-start;
            background: #fff;
            border: 1px solid var(--line);
        }

        .composer {
            flex-shrink: 0;
            display: flex;
            gap: 8px;
            padding: 14px 20px;
            border-top: 1px solid var(--line);
            background: #fff;
        }

        .composer input {
            flex: 1;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 11px 12px;
            outline: none;
        }

        .composer input:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 3px #dbeafe;
        }

        .chunk-actions {
            flex-shrink: 0;
            padding: 14px 20px 0;
        }

        .chunk {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px;
            background: #fff;
        }

        .chunk strong {
            display: block;
            margin-bottom: 6px;
        }

        .chunk span {
            display: inline-block;
            color: #475569;
            background: #f1f5f9;
            border-radius: 999px;
            padding: 2px 8px;
            font-size: 12px;
        }

        .chunk p {
            margin: 8px 0 0;
            color: #374151;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .empty {
            color: var(--muted);
        }

        .doc-list::-webkit-scrollbar,
        .messages::-webkit-scrollbar,
        .chunk-list::-webkit-scrollbar {
            width: 8px;
        }

        .doc-list::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 999px;
        }

        .messages::-webkit-scrollbar-thumb,
        .chunk-list::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }

        @media (max-width: 1100px) {
            body {
                overflow: auto;
            }

            .app {
                grid-template-columns: 1fr;
                height: auto;
                overflow: visible;
            }

            .sidebar,
            .main-column,
            .chat-pane,
            .chunks-pane {
                height: auto;
                min-height: 420px;
            }

            .doc-list,
            .messages,
            .chunk-list {
                max-height: 360px;
            }
        }

        .logo {
            /* width: 100%; */
            height: 90px;
            object-fit: contain;
            margin-top: 10px;
            display: block;


        }
    </style>
</head>

<body>
    <header class="topbar">
        <img src="{{ asset('images/Talk to Docs Logo (4).png') }}" alt="Logo" class="logo">
        <span>Chat with your documents</span>
    </header>

    <div class="app">
        <x-document-sidebar :documents="$documents" :document="$document" />

        <div class="main-column">
            @if (session('status'))
            <div class="flash status">{{ session('status') }}</div>
            @endif
            @if (session('error'))
            <div class="flash error">{{ session('error') }}</div>
            @endif
            <x-chat-pane :document="$document" :messages="$messages" :ready-to-chat="$readyToChat" />
        </div>

        <x-chunks-pane :document="$document" :chunks="$chunks" />
    </div>

    <script>
        const messages = document.querySelector('.messages');
        if (messages) messages.scrollTop = messages.scrollHeight;
    </script>
</body>

</html>