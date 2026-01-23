<table class="gap-2 border-collapse border border-gray-300 mt-4">
  <tr>
    <th>Province Name</th>
    <th>District Name</th>
    <th>Municipality Name</th>
  </tr>

@foreach ($forms as $form)
  <tr>
    <td>{{ $form->province_id }}</td>
    <td>{{ $form->district_id }}</td>
    <td>{{ $form->municipality_id }}</td>
  </tr>
@endforeach
</table>
<button><a href="{{route('location.create')}}">Add form</a></button>
