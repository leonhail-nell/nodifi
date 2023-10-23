import { HttpClientInterface, HttpMethod } from '@/utils';

export class MockClient implements HttpClientInterface {
  private currentMethod: HttpMethod = 'post';
  private currentEndpoint: string = '';
  private mockResponses: Array<{ method: string; endpoint: string; response: object }> = [];

  public mockEndpoint(method: HttpMethod, endpoint: string): MockClient {
    this.currentMethod = method;
    this.currentEndpoint = endpoint;

    return this;
  }

  public withResponse(...responses: object[]): MockClient {
    if (!this.currentEndpoint.length) {
      throw new Error(
        'Cannot add mock response as no endpoint has been set! You may need to call MockClient.mockEndpoint() first.'
      );
    }

    responses.forEach((response) => {
      this.mockResponses.push({
        method: this.currentMethod,
        endpoint: this.currentEndpoint,
        response,
      });
    });

    this.currentMethod = 'get';
    this.currentEndpoint = '';

    return this;
  }

  public async get<ResponsePayload>(endpoint: string): Promise<ResponsePayload> {
    return (await this.imitateAsyncDelay()).resolveMockedResponse('get', endpoint) as ResponsePayload;
  }

  public async post<ResponsePayload>(endpoint: string): Promise<ResponsePayload> {
    return (await this.imitateAsyncDelay()).resolveMockedResponse('post', endpoint) as ResponsePayload;
  }

  public async patch<ResponsePayload>(endpoint: string): Promise<ResponsePayload> {
    return (await this.imitateAsyncDelay()).resolveMockedResponse('patch', endpoint) as ResponsePayload;
  }

  public async delete<ResponsePayload>(endpoint: string): Promise<ResponsePayload> {
    return (await this.imitateAsyncDelay()).resolveMockedResponse('delete', endpoint) as ResponsePayload;
  }

  private async imitateAsyncDelay(): Promise<MockClient> {
    return new Promise((resolve) => setTimeout(() => resolve(this), Math.random() * 1000));
  }

  private resolveMockedResponse(method: HttpMethod, endpoint: string): unknown {
    const validResponses = this.mockResponses.filter(
      (response) => response.method === method && response.endpoint === endpoint
    );

    if (!validResponses.length) {
      throw new Error(`No mocked response for ${method} ${endpoint}.`);
    }

    return validResponses.at(Math.floor(Math.random() * validResponses.length))?.response;
  }
}
