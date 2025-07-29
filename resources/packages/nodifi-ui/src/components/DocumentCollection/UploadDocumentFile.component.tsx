import { LinearProgress, Stack, Typography } from '@mui/material';
import { DocumentCollectionEnumsDocumentType, TypeOfDocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { ReactNode, useCallback, useEffect, useState } from 'react';
import { useUploadDocumentCollectionDocument } from '../../hooks/DocumentCollection/useUploadDocumentCollectionDocument';
import { formatBytes, getServerError } from '../../utils';
import { DocumentCollectionFile } from './UploadDocument.component';

interface UploadDocumentFileProps {
  hashId: string;
  type: TypeOfDocumentCollectionEnumsDocumentType;
  name: string;
  file: DocumentCollectionFile;
  icon: ReactNode;
  subjectId: string;
  isForBusiness: boolean;
}

export const UploadDocumentFile = ({
  hashId,
  type,
  name,
  file,
  icon,
  subjectId,
  isForBusiness,
}: UploadDocumentFileProps) => {
  const [uploadInitiated, setUploadInitiated] = useState(false);

  const { mutate, error, progress } = useUploadDocumentCollectionDocument();

  const fileDetails = useCallback(
    (file: DocumentCollectionFile) => {
      if (error) {
        return (
          <Typography variant="small" color="error">
            Failed to upload: {getServerError(error)}
          </Typography>
        );
      }

      if (progress === 100) {
        return <Typography variant="small">{formatBytes(file.file?.size)}</Typography>;
      }

      return <LinearProgress variant="determinate" value={progress} sx={{ marginTop: 1 }} />;
    },
    [error, progress]
  );

  useEffect(() => {
    if (uploadInitiated) return;

    mutate({
      hashId,
      data: {
        type,
        file: file.file,
        ...(type === DocumentCollectionEnumsDocumentType.Custom ? { name } : {}),
        ...(isForBusiness ? { businessId: subjectId } : { personId: subjectId }),
      },
    });

    setUploadInitiated(true);
  }, [hashId, file.file, type, name, isForBusiness, subjectId, mutate, uploadInitiated, setUploadInitiated]);

  return (
    <Stack direction="row" alignItems="center" spacing={2} key={file.id}>
      {icon}
      <Stack flexGrow={1}>
        <Typography sx={{ wordBreak: 'break-all' }}>{file.file.name}</Typography>
        {fileDetails(file)}
      </Stack>
    </Stack>
  );
};
