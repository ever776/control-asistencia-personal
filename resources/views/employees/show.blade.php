<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('Detalles del Empleado') }}
            </h2>
            <a href="{{ route('employees.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                ← Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Nombre</label>
                            <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $employee->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Documento</label>
                            <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $employee->document }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Departamento</label>
                            <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $employee->department }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Cargo</label>
                            <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $employee->position }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Horario</label>
                            <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">
                                {{ $employee->schedule?->name ?? 'Sin asignar' }}
                                @if($employee->schedule)
                                    ({{ $employee->schedule->entry_time }} - {{ $employee->schedule->exit_time }})
                                @endif
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Estado</label>
                            <p class="mt-1">
                                <span class="px-2 py-1 text-sm font-semibold rounded-full {{ $employee->status === 'active' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' }}">
                                    {{ $employee->status === 'active' ? 'Activo' : 'Inactivo' }}
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="mt-8 flex gap-4">
                        <a href="{{ route('employees.edit', $employee->id) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                            Editar
                        </a>
                        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition" onclick="return confirm('¿Estás seguro de eliminar este empleado?')">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>