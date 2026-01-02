<form action="{{ url('blog/store') }}" method="post">
  <p><input type=text" name="title" value="{{ old('title') }}"></p>
  <p><textarea name="body">{{old('body')}}</textarea>
  <p class="btn"><button type="submit" name="entry blog">送信</button>
@csrf
</form>
