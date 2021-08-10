@include('api-docs.bits.resource-structure', ['kinds' => $data['kinds']])

@include('api-docs.bits.resource-headers', ['data' => $data])

@include('api-docs.bits.resource-requests', ['data' => $data])

@include('api-docs.bits.resource-relationships', ['data' => $data])

@include('api-docs.bits.resource-examples', ['data' => $data])
