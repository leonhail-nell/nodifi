{{/*
Common labels for `nodifi-data`
*/}}
{{- define "nodifi-data.labels" -}}
helm.sh/chart: {{ .Chart.Name }}
{{ include "nodifi-data.selectorLabels" . | trim }}
app.kubernetes.io/version: {{ .Values.tag | squote }}
app.kubernetes.io/component: web
app.kubernetes.io/managed-by: {{ .Release.Service }}
app.kubernetes.io/part-of: {{ .Chart.Name }}
{{- end }}

{{/*
Selector labels for `nodifi-data`
*/}}
{{- define "nodifi-data.selectorLabels" -}}
app.kubernetes.io/name: {{ .Chart.Name }}
app.kubernetes.io/instance: {{ .Chart.Name }}
{{- end }}

{{/*
Tenant helper for migrations and seeding
*/}}
{{- define "nodifi.tenants" -}}
{{ range .Values.nodifi.tenants }} --tenants='{{ . }}'{{ end }}
{{- end }}

{{/*
Common labels for `queue-worker`
*/}}
{{- define "queue-worker.labels" -}}
helm.sh/chart: {{ .Chart.Name }}
{{ include "queue-worker.selectorLabels" . | trim }}
app.kubernetes.io/version: {{ .Values.tag | squote }}
app.kubernetes.io/component: queue
app.kubernetes.io/managed-by: {{ .Release.Service }}
app.kubernetes.io/part-of: {{ .Chart.Name }}
{{- end }}

{{/*
Common labels for `queue-worker-nodificrm`
*/}}
{{- define "queue-worker-nodificrm.labels" -}}
helm.sh/chart: {{ .Chart.Name }}
{{ include "queue-worker-nodificrm.selectorLabels" . | trim }}
app.kubernetes.io/version: {{ .Values.tag | squote }}
app.kubernetes.io/component: queue
app.kubernetes.io/managed-by: {{ .Release.Service }}
app.kubernetes.io/part-of: {{ .Chart.Name }}
{{- end }}

{{/*
Common labels for `queue-worker-psp`
*/}}
{{- define "queue-worker-psp.labels" -}}
helm.sh/chart: {{ .Chart.Name }}
{{ include "queue-worker-psp.selectorLabels" . | trim }}
app.kubernetes.io/version: {{ .Values.tag | squote }}
app.kubernetes.io/component: queue
app.kubernetes.io/managed-by: {{ .Release.Service }}
app.kubernetes.io/part-of: {{ .Chart.Name }}
{{- end }}

{{/*
Selector labels for `schedule-worker`
*/}}
{{- define "schedule-worker.selectorLabels" -}}
app.kubernetes.io/name: schedule-worker
app.kubernetes.io/instance: schedule-worker
{{- end }}

{{/*
Common labels for `schedule-worker`
*/}}
{{- define "schedule-worker.labels" -}}
helm.sh/chart: {{ .Chart.Name }}
{{ include "schedule-worker.selectorLabels" . | trim }}
app.kubernetes.io/version: {{ .Values.tag | squote }}
app.kubernetes.io/component: worker
app.kubernetes.io/managed-by: {{ .Release.Service }}
app.kubernetes.io/part-of: {{ .Chart.Name }}
{{- end }}

{{/*
Selector labels for `queue-worker`
*/}}
{{- define "queue-worker.selectorLabels" -}}
app.kubernetes.io/name: queue-worker
app.kubernetes.io/instance: queue-worker
{{- end }}

{{/*
Selector labels for `queue-worker-nodificrm`
*/}}
{{- define "queue-worker-nodificrm.selectorLabels" -}}
app.kubernetes.io/name: queue-worker-nodificrm
app.kubernetes.io/instance: queue-worker-nodificrm
{{- end }}

{{/*
Selector labels for `queue-worker-psp`
*/}}
{{- define "queue-worker-psp.selectorLabels" -}}
app.kubernetes.io/name: queue-worker-psp
app.kubernetes.io/instance: queue-worker-psp
{{- end }}

{{/*
Common labels for `mysql`
*/}}
{{- define "mysql.labels" -}}
helm.sh/chart: {{ .Chart.Name }}
{{ include "mysql.selectorLabels" . | trim }}
app.kubernetes.io/version: "8"
app.kubernetes.io/component: db
app.kubernetes.io/managed-by: {{ .Release.Service }}
app.kubernetes.io/part-of: {{ .Chart.Name }}
{{- end }}

{{/*
Selector labels for `mysql`
*/}}
{{- define "mysql.selectorLabels" -}}
app.kubernetes.io/name: mysql
app.kubernetes.io/instance: {{ .Chart.Name }}
{{- end }}

{{/*
Common labels for `mailpit`
*/}}
{{- define "mailpit.labels" -}}
helm.sh/chart: {{ .Chart.Name }}
{{ include "mailpit.selectorLabels" . | trim }}
app.kubernetes.io/version: "latest"
app.kubernetes.io/component: mail
app.kubernetes.io/managed-by: {{ .Release.Service }}
app.kubernetes.io/part-of: {{ .Chart.Name }}
{{- end }}

{{/*
Selector labels for `mailpit`
*/}}
{{- define "mailpit.selectorLabels" -}}
app.kubernetes.io/name: mailpit
app.kubernetes.io/instance: {{ .Chart.Name }}
{{- end }}
