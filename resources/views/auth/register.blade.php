<x-layout title="Register">
    <h1 class="text-center mb-4">Register</h1>

    <div class="row justify-content-center">
        <div class="col-12 col-md-6">
            <form class="p-4 border rounded bg-light">
                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" class="form-control" placeholder="Inserisci nome">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" placeholder="Inserisci email">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" placeholder="Inserisci password">
                </div>

                <button type="button" class="btn btn-primary w-100">Registrati</button>
            </form>
        </div>
    </div>
</x-layout>