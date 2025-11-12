<!--
INSERT IN THIS FILE DINAMIC GENERATED TAGS TO BE INCLUDED IN THE BUILT APP
you can use blade syntax ( {{$varname}} ) cause this will be injected into a blade file
-->

<!-- Localizer and initial app data -->
<script type="text/javascript">
    window.__INITIAL_STATE__ = "{!! addslashes(json_encode($commonAppData)) !!}";
</script>

<!-- Metakeywords -->
<title>{{$title}}</title>
<meta name="description" content="{{$description}}" />
<meta name="keywords" content="{{ $keywords }}" />
