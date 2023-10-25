import { describe, expect, it } from 'vitest';
import { MockClient } from './mockClient';

describe('mockClient', () => {
  it('returns mocked data', async () => {
    const mockClient = new MockClient();

    mockClient.mockEndpoint('get', 'foo/bar', {
      foo: 'bar',
      lorem: 'ipsum',
    });

    const data = await mockClient.get('foo/bar');

    expect(data).toEqual({
      foo: 'bar',
      lorem: 'ipsum',
    });
  });

  it('returns null data', async () => {
    const mockClient = new MockClient();

    mockClient.mockEndpoint('get', 'foo/bar', null);

    const data = await mockClient.get('foo/bar');

    expect(data).toBeNull();
  });

  it('fails if there are no mocked responses', async () => {
    const mockClient = new MockClient();

    await expect(() => mockClient.get('foo/bar')).rejects.toThrowError();
  });

  it('handles multiple responses', async () => {
    const mockClient = new MockClient();

    mockClient.mockEndpoint(
      'get',
      'foo/bar',
      {
        foo: 'bar',
        lorem: 'ipsum',
      },
      {
        foo: 'bar2',
        lorem: 'ipsum2',
      }
    );

    const data = await mockClient.get<{ foo: string }>('foo/bar');

    expect(['bar', 'bar2'].includes(data.foo)).toBe(true);
  });
});
