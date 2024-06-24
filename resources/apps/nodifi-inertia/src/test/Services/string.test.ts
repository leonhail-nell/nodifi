import { after, before, trim } from '@/Services/string';
import { describe, expect, it } from 'vitest';

describe('after', () => {
  it.each([
    ['Happy go lucky!', 'go', ' lucky!'],
    ['https://example.test/start?foo=bar', '?', 'foo=bar'],
    ['https://example.test/start?foo=bar', 'test/', 'start?foo=bar'],
    ['https://example.test/start?foo=bar', 'notInTheString', ''],
    ['https://example.test/start?foo=bar', '', 'https://example.test/start?foo=bar'],
    ['https://example.test/start?foo=bar', 'https://example.test/start?foo=bar', ''],
  ])('should return the string after the given substring', (str, search, expected) => {
    expect(after(str, search)).toBe(expected);
  });
});

describe('before', () => {
  it.each([
    ['Happy go lucky!', 'go', 'Happy '],
    ['https://example.test/start?foo=bar', '?', 'https://example.test/start'],
    ['https://example.test/start?foo=bar', 'test/', 'https://example.'],
    ['https://example.test/start?foo=bar', 'notInTheString', 'https://example.test/start?foo=bar'],
    ['https://example.test/start?foo=bar', '', ''],
    ['https://example.test/start?foo=bar', 'https://example.test/start?foo=bar', ''],
  ])('should return the string before a given substring', (str, search, expected) => {
    expect(before(str, search)).toBe(expected);
  });
});

describe('trim', () => {
  it.each([
    ['https://foo.bar/bax?hello=world&happy=lucky', 'https://', 'foo.bar/bax?hello=world&happy=lucky'],
    ['/a-route/', '/', 'a-route'],
    ['?some=params', '?', 'some=params'],
    ['replacemeDONTREPLACEMEreplaceme', 'replaceme', 'DONTREPLACEME'],
  ])('trims the given string from the beginning and end of a string', (str, characters, expected) => {
    expect(trim(str, characters)).toBe(expected);
  });

  it.each([
    ['foobarbazfoobar', 'foo', 'bar', 'baz'],
    ['foobarbazbarfoo', 'foo', 'bar', 'baz'],
    ['barfoobazfoobar', 'foo', 'bar', 'baz'],
  ])('trims multiple strings from the beginning and end of a string', (str, characters1, characters2, expected) => {
    expect(trim(str, characters1, characters2)).toBe(expected);
  });
});
