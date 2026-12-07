<h2>New project created</h2>

<p>Title: {{ $project->title }}</p>
<p>Client: {{ $project->client->name }}</p>
<p>Status: {{ $project->status }}</p>
<p>Deadline: {{ $project->deadline ?? '-' }}</p>
