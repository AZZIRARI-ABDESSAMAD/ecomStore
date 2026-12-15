const BACKEND_ORIGIN = 'https://ecomapi-fkbhb8dacmgbbcc2.belgiumcentral-01.azurewebsites.net'

const HOP_BY_HOP_HEADERS = [
  'connection',
  'keep-alive',
  'proxy-authenticate',
  'proxy-authorization',
  'te',
  'trailer',
  'transfer-encoding',
  'upgrade',
]

export async function onRequest(context) {
  const request = context.request
  const incomingUrl = new URL(request.url)
  const targetUrl = new URL(
    `${incomingUrl.pathname}${incomingUrl.search}`,
    BACKEND_ORIGIN,
  )

  const headers = new Headers(request.headers)
  headers.delete('host')
  headers.delete('content-length')

  for (const header of HOP_BY_HOP_HEADERS) {
    headers.delete(header)
  }

  const method = request.method.toUpperCase()
  const response = await fetch(targetUrl.toString(), {
    method,
    headers,
    body: method === 'GET' || method === 'HEAD' ? undefined : request.body,
    redirect: 'manual',
  })

  return new Response(response.body, {
    status: response.status,
    statusText: response.statusText,
    headers: response.headers,
  })
}
