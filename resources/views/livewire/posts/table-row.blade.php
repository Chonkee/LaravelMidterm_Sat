<tr class="{{ $post->isArchived ? 'bg-gray-500 border border-white text-white' : '' }}">
    <td class="px-6 py-4 text-center">{{ $post->id }}</td>
    <td class="px-6 py-4 text-center">{{ $post->title }}</td>
    <td class="px-6 py-4 text-center">{{ $post->content }}</td>
    <td class="px-6 py-4 whitespace-nowrap text-center {{ $post->isArchived ? 'Archived' : ''}}">
        <a href="#" wire:click="archive" onclick="return confirm('Are you sure?')" class=" text-blue-600 hover:underline border px-4 py-2 bg-blue-100 hover:bg-blue-300" >{{ $post->isArchived ? 'Unarchive' : 'Archive' }}</a>
    </td>
</tr>