<x-layouts::app :title="__('Salles fermées')">
    <section class="w-full space-y-6">
        <x-flash />

        <div>
            <x-ui.heading size="xl">{{ __('Salles fermées') }}</x-ui.heading>
            <x-ui.text class="mt-1">
                {{ __('Fermez une salle en indiquant le motif de fermeture.') }}
            </x-ui.text>
        </div>

        <form method="POST" action="{{ route('admin.rooms.store') }}" class="max-w-xl space-y-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            @csrf

            <x-ui.select name="room" label="{{ __('Salle') }}">
                <option value="">{{ __('Choisir une salle') }}</option>
                @foreach ($rooms as $room)
                    <x-ui.option value="{{ $room }}" :selected="old('room') === $room">
                        {{ $room }}
                    </x-ui.option>
                @endforeach
            </x-ui.select>

            <x-ui.field>
                <x-ui.label for="reason">{{ __('Motif') }}</x-ui.label>
                <textarea
                    id="reason"
                    name="reason"
                    rows="3"
                    class="block w-full rounded-lg border border-zinc-200 bg-white p-3 text-sm text-zinc-900 shadow-xs focus:outline-none focus:ring-2 focus:ring-zinc-800/20 dark:border-zinc-600 dark:bg-zinc-900 dark:text-white"
                >{{ old('reason') }}</textarea>
                <x-ui.error name="reason" />
            </x-ui.field>

            <x-ui.button type="submit" variant="primary">
                {{ __('Fermer la salle') }}
            </x-ui.button>
        </form>

        <div class="rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="border-b border-zinc-200 p-4 dark:border-zinc-700">
                <x-ui.heading size="lg">{{ __('Salles actuellement fermées') }}</x-ui.heading>
            </div>

            <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse ($closedRooms as $closedRoom)
                    <div class="flex items-center justify-between gap-4 p-4">
                        <div>
                            <p class="font-medium">{{ $closedRoom->room->value }}</p>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $closedRoom->reason }}</p>
                        </div>

                        <form method="POST" action="{{ route('admin.rooms.destroy', $closedRoom) }}">
                            @csrf
                            @method('DELETE')
                            <x-ui.button type="submit" variant="secondary">
                                {{ __('Rouvrir') }}
                            </x-ui.button>
                        </form>
                    </div>
                @empty
                    <p class="p-4 text-zinc-500 dark:text-zinc-400">
                        {{ __('Aucune salle fermée.') }}
                    </p>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts::app>
