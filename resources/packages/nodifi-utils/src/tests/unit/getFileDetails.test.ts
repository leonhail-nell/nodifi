import { describe, expect, it } from 'vitest';
import { getFileDetails } from '../../getFileDetails';

describe('getFileDetails function', () => {
  it('should return empty when file is not provided', () => {
    const data = getFileDetails();
    expect(data).toEqual({ filename: '', extension: '' });
  });

  it('should return filename and extension when file is empty', () => {
    const file = new File([], 'emptyFile.txt');
    const data = getFileDetails(file);
    expect(data).toEqual({ filename: 'emptyFile', extension: 'txt' });
  });

  it('should return filename and extension when file has a name', () => {
    const file = new File(['content'], 'example.txt');
    const data = getFileDetails(file);
    expect(data).toEqual({ filename: 'example', extension: 'txt' });
  });

  it('should return filename and empty extension when file has no extension', () => {
    const file = new File(['content'], 'example');
    const data = getFileDetails(file);
    expect(data).toEqual({ filename: 'example', extension: '' });
  });

  it('should return empty filename and extension when file has no name', () => {
    const file = new File(['content'], '');
    const data = getFileDetails(file);
    expect(data).toEqual({ filename: '', extension: '' });
  });
});
