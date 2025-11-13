import { DocumentCollectionEnumsDocumentType, TypeOfDocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { getServerError } from '@nodifi/utils';
import { chain, sortBy } from 'lodash';
import { useCallback, useMemo, useState } from 'react';
import { DocumentCollectionFinishStates, TypeOfDocumentCollectionFinishStates } from '../../constants';
import { DocumentCollectionUploadFormSchema } from '../../schemas';
import { UploadedDocumentCollectionFile } from '../../types';

const additionalUploadPayload = (file: DocumentCollectionUploadFormSchema['files'][0]) => ({
  ...(file.type === DocumentCollectionEnumsDocumentType.Custom ? { name: file.name } : {}),
  ...(file.subjectType === 'entity' ? { businessId: file.subjectId } : { personId: file.subjectId }),
});

export type FileRequestData = {
  data: {
    type: TypeOfDocumentCollectionEnumsDocumentType;
    file: File;
    isTermsAccepted: boolean;
    name?: string;
    businessId?: string;
    personId?: string;
  };
};

interface UseSequentialDocumentCollectionFileUploadBeginUploadProps {
  onUpload: (data: FileRequestData) => Promise<void>;
  onFinishUpload: () => Promise<unknown>;
  isTermsAccepted: boolean;
  files: DocumentCollectionUploadFormSchema['files'];
  onProgress: () => void;
}

export const useSequentialDocumentCollectionFileUpload = () => {
  const [uploadedFiles, setUploadedFiles] = useState<UploadedDocumentCollectionFile[]>([]);
  const [state, setState] = useState<TypeOfDocumentCollectionFinishStates>(DocumentCollectionFinishStates.pending);

  const subjects = useMemo(
    () =>
      chain(uploadedFiles)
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
        .value(),
    [uploadedFiles]
  );

  const beginUpload = useCallback(
    async ({
      onUpload,
      onFinishUpload,
      isTermsAccepted,
      files,
      onProgress,
    }: UseSequentialDocumentCollectionFileUploadBeginUploadProps) => {
      setState(DocumentCollectionFinishStates.uploading);
      setUploadedFiles([]);

      let hasSuccesses = false;
      let hasFailures = false;

      for (const file of sortBy(files, (file) => `${file.subjectType}-${file.subjectId}-${file.type}`)) {
        try {
          setUploadedFiles((prev) => [
            ...prev,
            {
              ...file,
              state: 'uploading',
              error: '',
            },
          ]);

          await onUpload({
            data: {
              type: file.type,
              file: file.file,
              isTermsAccepted,
              ...additionalUploadPayload(file),
            },
          });

          hasSuccesses = true;

          setUploadedFiles((prev) => prev.map((f) => (f.file === file.file ? { ...f, state: 'success' } : f)));
        } catch (error) {
          hasFailures = true;

          setUploadedFiles((prev) =>
            prev.map((f) => (f.file === file.file ? { ...f, state: 'error', error: getServerError(error) } : f))
          );
        }

        onProgress();
      }

      if (hasSuccesses) {
        setState(DocumentCollectionFinishStates.finishing);

        // We would like this request to take a minimum of one second to
        // allow for any UI we display while dispatching this request
        // to be read by the user.
        await Promise.all([new Promise((res) => setTimeout(res, 1000)), onFinishUpload()]);

        onProgress();
      }

      setState(
        hasFailures ? DocumentCollectionFinishStates.finishedWithFailures : DocumentCollectionFinishStates.finished
      );
    },
    [setUploadedFiles, setState]
  );

  return { subjects, state, beginUpload };
};
