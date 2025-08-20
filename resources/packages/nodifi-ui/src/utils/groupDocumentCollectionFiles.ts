import { chain } from 'lodash';
import { UploadedDocumentCollectionFile, UploadedDocumentCollectionSubject } from '../types';

export const groupDocumentCollectionFiles = (
  files: UploadedDocumentCollectionFile[]
): UploadedDocumentCollectionSubject[] =>
  chain(files)
    .groupBy((file) => file.subjectId)
    .values()
    .map((filesForSubject) =>
      chain(filesForSubject)
        .groupBy((file) => file.type)
        .values()
        .map((filesForType) => ({
          title: filesForType[0].type ?? 'Unknown',
          files: filesForType,
        }))
        .value()
    )
    .map((documentsForSubject) => ({
      title: documentsForSubject[0].files[0].subjectName ?? 'Unknown',
      documents: documentsForSubject,
    }))
    .value();
