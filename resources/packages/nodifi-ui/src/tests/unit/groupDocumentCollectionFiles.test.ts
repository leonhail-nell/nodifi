import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { describe, expect, it } from 'vitest';
import { UploadedDocumentCollectionFile } from '../../types';
import { groupDocumentCollectionFiles } from '../../utils';

describe('groupDocumentCollectionFiles', () => {
  it('returns the correct format', () => {
    const file = new File([], 'file1.txt');

    const files = [
      {
        subjectType: 'individual',
        subjectId: '1',
        subjectName: 'Foo',
        type: DocumentCollectionEnumsDocumentType.Payslips,
        name: '',
        file,
        state: 'success',
      },
    ] as UploadedDocumentCollectionFile[];

    expect(groupDocumentCollectionFiles(files)).toStrictEqual([
      {
        title: 'Foo',
        documents: [
          {
            title: DocumentCollectionEnumsDocumentType.Payslips,
            files: [
              {
                subjectType: 'individual',
                subjectId: '1',
                subjectName: 'Foo',
                type: DocumentCollectionEnumsDocumentType.Payslips,
                name: '',
                file,
                state: 'success',
              },
            ],
          },
        ],
      },
    ]);
  });

  it('groups files', () => {
    const file = new File([], 'file1.txt');

    const files = [
      {
        subjectType: 'individual',
        subjectId: '1',
        subjectName: 'Foo',
        type: DocumentCollectionEnumsDocumentType.Payslips,
        name: '',
        file,
        state: 'success',
      },
      {
        subjectType: 'individual',
        subjectId: '1',
        subjectName: 'Foo',
        type: DocumentCollectionEnumsDocumentType.Payslips,
        name: '',
        file,
        state: 'success',
      },
    ] as UploadedDocumentCollectionFile[];

    expect(groupDocumentCollectionFiles(files)).toStrictEqual([
      {
        title: 'Foo',
        documents: [
          {
            title: DocumentCollectionEnumsDocumentType.Payslips,
            files: [
              {
                subjectType: 'individual',
                subjectId: '1',
                subjectName: 'Foo',
                type: DocumentCollectionEnumsDocumentType.Payslips,
                name: '',
                file,
                state: 'success',
              },
              {
                subjectType: 'individual',
                subjectId: '1',
                subjectName: 'Foo',
                type: DocumentCollectionEnumsDocumentType.Payslips,
                name: '',
                file,
                state: 'success',
              },
            ],
          },
        ],
      },
    ]);
  });

  it('groups documents', () => {
    const file = new File([], 'file1.txt');

    const files = [
      {
        subjectType: 'individual',
        subjectId: '1',
        subjectName: 'Foo',
        type: DocumentCollectionEnumsDocumentType.Payslips,
        name: '',
        file,
        state: 'success',
      },
      {
        subjectType: 'individual',
        subjectId: '1',
        subjectName: 'Foo',
        type: DocumentCollectionEnumsDocumentType.Passport,
        name: '',
        file,
        state: 'success',
      },
    ] as UploadedDocumentCollectionFile[];

    expect(groupDocumentCollectionFiles(files)).toStrictEqual([
      {
        title: 'Foo',
        documents: [
          {
            title: DocumentCollectionEnumsDocumentType.Payslips,
            files: [
              {
                subjectType: 'individual',
                subjectId: '1',
                subjectName: 'Foo',
                type: DocumentCollectionEnumsDocumentType.Payslips,
                name: '',
                file,
                state: 'success',
              },
            ],
          },
          {
            title: DocumentCollectionEnumsDocumentType.Passport,
            files: [
              {
                subjectType: 'individual',
                subjectId: '1',
                subjectName: 'Foo',
                type: DocumentCollectionEnumsDocumentType.Passport,
                name: '',
                file,
                state: 'success',
              },
            ],
          },
        ],
      },
    ]);
  });

  it('groups subjects', () => {
    const file = new File([], 'file1.txt');

    const files = [
      {
        subjectType: 'individual',
        subjectId: '1',
        subjectName: 'Foo',
        type: DocumentCollectionEnumsDocumentType.Payslips,
        name: '',
        file,
        state: 'success',
      },
      {
        subjectType: 'individual',
        subjectId: '2',
        subjectName: 'Bar',
        type: DocumentCollectionEnumsDocumentType.Payslips,
        name: '',
        file,
        state: 'success',
      },
    ] as UploadedDocumentCollectionFile[];

    expect(groupDocumentCollectionFiles(files)).toStrictEqual([
      {
        title: 'Foo',
        documents: [
          {
            title: DocumentCollectionEnumsDocumentType.Payslips,
            files: [
              {
                subjectType: 'individual',
                subjectId: '1',
                subjectName: 'Foo',
                type: DocumentCollectionEnumsDocumentType.Payslips,
                name: '',
                state: 'success',
                file,
              },
            ],
          },
        ],
      },
      {
        title: 'Bar',
        documents: [
          {
            title: DocumentCollectionEnumsDocumentType.Payslips,
            files: [
              {
                subjectType: 'individual',
                subjectId: '2',
                subjectName: 'Bar',
                type: DocumentCollectionEnumsDocumentType.Payslips,
                name: '',
                state: 'success',
                file,
              },
            ],
          },
        ],
      },
    ]);
  });
});
