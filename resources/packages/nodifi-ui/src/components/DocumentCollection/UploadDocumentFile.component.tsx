import Close from '@mui/icons-material/Close';
import Delete from '@mui/icons-material/Delete';
import Description from '@mui/icons-material/DescriptionOutlined';
import Done from '@mui/icons-material/Done';
import Image from '@mui/icons-material/ImageOutlined';
import PictureAsPdf from '@mui/icons-material/PictureAsPdfOutlined';
import { Button, LinearProgress, Stack, Typography } from '@mui/material';
import { formatBytes } from '@nodifi/utils';
import { useMemo } from 'react';
import { Motion } from '../common/Motion';

interface UploadDocumentFileProps {
  file: File;
  onFileDeleted?: (file: File) => void;
  uploadProgress?: number;
  errorMessage?: string;
  displayStatusIcon?: boolean;
}

export const UploadDocumentFile = ({
  file,
  onFileDeleted,
  errorMessage,
  uploadProgress,
  displayStatusIcon,
}: UploadDocumentFileProps) => {
  const fileDetails = useMemo(() => {
    if (errorMessage) {
      return (
        <Typography variant="small" color="error">
          {errorMessage}
        </Typography>
      );
    }

    if (uploadProgress === undefined || uploadProgress >= 100) {
      return <Typography variant="small">{formatBytes(file.size)}</Typography>;
    }

    return <LinearProgress variant="determinate" value={uploadProgress} sx={{ marginTop: 1 }} />;
  }, [errorMessage, uploadProgress, file]);

  const iconForFileExtension = useMemo(() => {
    const extension = file.name.split('.').pop() ?? '';

    if (['png', 'jpeg', 'jpg'].includes(extension)) {
      return <Image color="primary" />;
    }

    if (extension === 'pdf') {
      return <PictureAsPdf color="error" />;
    }

    return <Description color="primary" />;
  }, [file]);

  const statusIcon = useMemo(() => {
    if (uploadProgress !== undefined || !displayStatusIcon) {
      return;
    }

    if (errorMessage) {
      return <Close color="error" />;
    }

    return <Done color="success" />;
  }, [uploadProgress, errorMessage, displayStatusIcon]);

  return (
    <Stack direction="row" flexGrow={1} alignItems="center" spacing={2}>
      {iconForFileExtension}

      <Stack flexGrow={1}>
        <Typography sx={{ wordBreak: 'break-all' }}>{file.name}</Typography>

        {fileDetails}
      </Stack>

      {onFileDeleted && (
        <Button
          variant="light"
          onClick={() => onFileDeleted?.(file)}
          color="error"
          sx={{
            p: 1,
            minWidth: 'unset',
          }}
        >
          <Delete />
        </Button>
      )}

      {!!statusIcon && (
        <Motion type="slideAndFadeIn" animate={true} initial={{ translateY: 10, opacity: 0 }}>
          {statusIcon}
        </Motion>
      )}
    </Stack>
  );
};
