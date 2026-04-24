<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration - Messages</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-container { max-width: 900px; margin: 40px auto; padding: 20px; font-family: sans-serif; }
        .message-card { 
            background: #fff; border-radius: 10px; padding: 20px; margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 5px solid #38bdf8;
            display: flex; justify-content: space-between; align-items: flex-start;
        }
        .message-info h3 { margin: 0 0 10px 0; color: #1e293b; }
        .message-info p { margin: 5px 0; color: #64748b; }
        .btn-delete { 
            background: #ef4444; color: white; border: none; padding: 10px 15px; 
            border-radius: 6px; cursor: pointer; transition: 0.3s;
        }
        .btn-delete:hover { background: #dc2626; transform: scale(1.05); }
        .stats { margin-bottom: 30px; font-size: 1.2rem; color: #1e293b; font-weight: bold; }
    </style>
</head>
<body style="background-color: #f8fafc;">

    <div class="admin-container">
        <h1><i class="fas fa-envelope-open-text"></i> Gestion des Messages</h1>
        
        <div class="stats">
            Vous avez <span style="color: #38bdf8;">{{ $messages->count() }}</span> message(s) au total.
        </div>

        @if(session('success'))
            <div style="padding: 15px; background: #dcfce7; color: #166534; border-radius: 8px; margin-bottom: 20px;">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @foreach($messages as $msg)
            <div class="message-card">
                <div class="message-info">
                    <h3><i class="fas fa-user"></i> {{ $msg->nom }}</h3>
                    <p><strong><i class="fas fa-at"></i> Email :</strong> {{ $msg->email }}</p>
                    <p><strong><i class="fas fa-comment"></i> Message :</strong></p>
                    <p style="background: #f1f5f9; padding: 10px; border-radius: 5px; color: #334155;">
                        {{ $msg->message }}
                    </p>
                    <p style="font-size: 0.8rem; margin-top: 10px;">
                        <i class="fas fa-clock"></i> Reçu le : {{ $msg->created_at->format('d/m/Y à H:i') }}
                    </p>
                </div>

                <form action="{{ route('contact.destroy', $msg->id) }}" method="POST" onsubmit="return confirm('Supprimer ce message ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete" title="Supprimer">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        @endforeach

        <a href="/" style="display: inline-block; margin-top: 20px; color: #38bdf8; text-decoration: none;">
            <i class="fas fa-arrow-left"></i> Retour au portfolio
        </a>
    </div>

</body>
</html>