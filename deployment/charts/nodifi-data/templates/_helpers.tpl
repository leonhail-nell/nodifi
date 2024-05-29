{{/*
The instance name
*/}}
{{- define "nodifi.instanceName" -}}
{{ .Values.baseName | default "nodifi" }}-{{ .Values.tag }}
{{- end }}

{{/*
Common labels for `nodifi`
*/}}
{{- define "nodifi.labels" -}}
helm.sh/chart: {{ .Chart.Name }}
{{ include "nodifi.selectorLabels" . }}
app.kubernetes.io/version: {{ .Values.tag }}
app.kubernetes.io/component: web
app.kubernetes.io/managed-by: {{ .Release.Service }}
app.kubernetes.io/part-of: {{ .Values.baseName | default "nodifi" }}
{{- end }}

{{/*
Selector labels for `nodifi`
*/}}
{{- define "nodifi.selectorLabels" -}}
app.kubernetes.io/name: {{ .Values.baseName | default "nodifi" }}
app.kubernetes.io/instance: {{ include "nodifi.instanceName" . }}
{{- end }}

{{/*
Common labels for `nodifi`
*/}}
{{- define "mysql.labels" -}}
helm.sh/chart: {{ .Chart.Name }}
{{ include "mysql.selectorLabels" . }}
app.kubernetes.io/version: "8"
app.kubernetes.io/component: db
app.kubernetes.io/managed-by: {{ .Release.Service }}
app.kubernetes.io/part-of: {{ .Values.baseName | default "nodifi" }}
{{- end }}

{{/*
Selector labels for `nodifi`
*/}}
{{- define "mysql.selectorLabels" -}}
app.kubernetes.io/name: mysql
app.kubernetes.io/instance: mysql-8-{{ .Values.tag }}
{{- end }}

{{/*
Common labels for `nodifi`
*/}}
{{- define "mailpit.labels" -}}
helm.sh/chart: {{ .Chart.Name }}
{{ include "mailpit.selectorLabels" . }}
app.kubernetes.io/version: "latest"
app.kubernetes.io/component: mail
app.kubernetes.io/managed-by: {{ .Release.Service }}
app.kubernetes.io/part-of: {{ .Values.baseName | default "nodifi" }}
{{- end }}

{{/*
Selector labels for `nodifi`
*/}}
{{- define "mailpit.selectorLabels" -}}
app.kubernetes.io/name: mailpit
app.kubernetes.io/instance: mailpit-latest-{{ .Values.tag }}
{{- end }}
