import { LinearProgress, Stack, Typography } from '@mui/material';
import { TypeOfDocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { ReactNode, useCallback, useEffect, useState } from 'react';
import { useUploadDocumentCollectionDocument } from '../../hooks/DocumentCollection/useUploadDocumentCollectionDocument';
import { formatBytes, getServerError } from '../../utils';
import { DocumentCollectionFile } from './UploadDocument.component';

interface UploadDocumentFileProps {
  hashId: string;
  type: TypeOfDocumentCollectionEnumsDocumentType;
  file: DocumentCollectionFile;
  icon: ReactNode;
  extraUploadData: Record<string, string>;
}

export const UploadDocumentFile = ({ hashId, type, file, icon, extraUploadData }: UploadDocumentFileProps) => {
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
        ...extraUploadData,
      },
    });

    setUploadInitiated(true);
  }, [hashId, file.file, type, mutate, uploadInitiated, setUploadInitiated, extraUploadData]);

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
