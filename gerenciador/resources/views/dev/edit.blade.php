

<style>
/* ===== BASE ===== */
body {
    background: #f1f5f9;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* ===== CONTAINER ===== */
.container {
    max-width: 1000px;
    margin: 50px auto;
    padding: 20px;
}

/* ===== CARD ===== */
.card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

/* ===== HEADER ===== */
.card-header {
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
    color: white;
    padding: 20px 30px;
}

.card-header h2 {
    margin: 0;
    font-weight: 500;
}

/* ===== BODY ===== */
.card-body {
    padding: 30px;
}

/* ===== GRID ===== */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full {
    grid-column: span 2;
}

label {
    margin-bottom: 6px;
    font-weight: 500;
    color: #334155;
}

.form-control {
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    transition: 0.2s;
    font-size: 14px;
}

.form-control:focus {
    border-color: #2563eb;
    outline: none;
    box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
}

/* ===== ACTIONS ===== */
.form-actions {
    margin-top: 30px;
    display: flex;
    justify-content: flex-end;
    gap: 15px;
}

.btn-primary {
    background: #2563eb;
    color: white;
    padding: 10px 22px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    font-weight: 500;
    transition: 0.2s;
}

.btn-primary:hover {
    background: #1d4ed8;
}

.btn-secondary {
    background: #64748b;
    color: white;
    padding: 10px 22px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.2s;
}

.btn-secondary:hover {
    background: #475569;
}

/* ===== RESPONSIVO ===== */
@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: span 1;
    }
}
</style>

<div class="container">
    <div class="card">

        <div class="card-header">
            <h2>Editar Tarefa</h2>
        </div>

        <div class="card-body">

            <form action="{{ route('dev.update', $tarefa->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-grid">

                    {{-- TÍTULO --}}
                    <div class="form-group">
                        <label>Título</label>
                        <input type="text"
                               name="titulo"
                               class="form-control"
                               value="{{ old('titulo', $tarefa->titulo) }}"
                               required>
                    </div>

                    {{-- PRAZO --}}
                    <div class="form-group">
                        <label>Prazo</label>
                        <input type="date"
                               name="prazo"
                               class="form-control"
                               value="{{ old('prazo', $tarefa->prazo) }}"
                               required>
                    </div>

                    {{-- STATUS --}}
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="pendente" {{ $tarefa->status == 'pendente' ? 'selected' : '' }}>
                                Pendente
                            </option>
                            <option value="em andamento" {{ $tarefa->status == 'em andamento' ? 'selected' : '' }}>
                                Em andamento
                            </option>
                            <option value="concluida" {{ $tarefa->status == 'concluida' ? 'selected' : '' }}>
                                Concluída
                            </option>
                        </select>
                    </div>

                    {{-- PRIORIDADE --}}
                    <div class="form-group">
                        <label>Prioridade</label>
                        <select name="prioridade" class="form-control" required>
                            <option value="alta" {{ $tarefa->prioridade == 'alta' ? 'selected' : '' }}>
                                Alta
                            </option>
                            <option value="media" {{ $tarefa->prioridade == 'media' ? 'selected' : '' }}>
                                Média
                            </option>
                            <option value="baixa" {{ $tarefa->prioridade == 'baixa' ? 'selected' : '' }}>
                                Baixa
                            </option>
                        </select>
                    </div>

                    {{-- PROJETO --}}
                    <div class="form-group full">
                        <label>Projeto</label>
                        <select name="projetos_id" class="form-control" required>
                            @foreach($projetos as $projeto)
                                <option value="{{ $projeto->id }}"
                                    {{ $tarefa->projetos_id == $projeto->id ? 'selected' : '' }}>
                                    {{ $projeto->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- RESPONSÁVEL --}}
                    <div class="form-group full">
                        <label>Responsável</label>
                        <select name="responsible_id" class="form-control" required>
                            @foreach($usuarios as $usuario)
                                <option value="{{ $usuario->id }}"
                                    {{ $tarefa->responsible_id == $usuario->id ? 'selected' : '' }}>
                                    {{ $usuario->name }} ({{ $usuario->equipe }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- DESCRIÇÃO --}}
                    <div class="form-group full">
                        <label>Descrição</label>
                        <textarea name="descricao"
                                  class="form-control"
                                  rows="4"
                                  required>{{ old('descricao', $tarefa->descricao) }}</textarea>
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        Atualizar Tarefa
                    </button>

                    <a href="{{ route('dev.index') }}" class="btn-secondary">
                        Cancelar
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

