import Description from '@mui/icons-material/Description';
import Image from '@mui/icons-material/Image';
import PictureAsPdf from '@mui/icons-material/PictureAsPdf';
import { Stack, styled, TextField, Typography } from '@mui/material';
import { TypeOfDocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { range } from 'lodash';
import { ChangeEvent, useCallback, useState } from 'react';
import { UploadDocumentFile } from './UploadDocumentFile.component';

const iconForFileExtension = (filename: string) => {
  const extension = filename.split('.').pop() ?? '';

  if (['png', 'jpeg', 'jpg'].includes(extension)) {
    return <Image color="primary" />;
  }

  if (extension === 'pdf') {
    return <PictureAsPdf color="primary" />;
  }

  return <Description color="primary" />;
};

const StyledTextField = styled(TextField)(({ theme }) => ({
  '.MuiInputBase-root': {
    paddingTop: 4,
    paddingBottom: 6,
    paddingLeft: 10,
    paddingRight: 10,
  },
  '.MuiOutlinedInput-notchedOutline': {
    borderRadius: 4,
    borderWidth: 2,
    borderStyle: 'dashed',
    borderColor: theme.palette.primary.main,
    transition: '0.25s all',
  },
}));

export interface DocumentCollectionFile {
  id: string;
  file: File;
}

interface UploadDocumentProps {
  hashId: string;
  onChange?: (files: DocumentCollectionFile[]) => void;
  previouslyUploaded?: string[];
  type: TypeOfDocumentCollectionEnumsDocumentType;
}

export const UploadDocument = ({ hashId, onChange, previouslyUploaded = [], type }: UploadDocumentProps) => {
  const [files, setFiles] = useState<DocumentCollectionFile[]>([]);

  const handleChange = useCallback(
    (event: ChangeEvent<HTMLInputElement>) => {
      const inputFiles = range(event.target.files?.length ?? 0)
        .map((i) => event.target.files?.item(i))
        .filter((file) => !!file)
        .map((file) => ({
          id: file.lastModified.toString() + Date.now().toString(),
          name: file.name,
          isPreviouslyUploaded: false,
          file,
        }));

      setFiles([...files, ...inputFiles]);
      onChange?.([...files, ...inputFiles]);
    },
    [onChange, setFiles, files]
  );

  return (
    <Stack spacing={2}>
      <StyledTextField
        type="file"
        slotProps={{
          input: {
            inputProps: {
              multiple: true,
              accept: '.png,.jpeg,.pdf,.doc,.docx',
            },
          },
        }}
        onChange={handleChange}
      />

      {previouslyUploaded.map((name, i) => (
        <Stack direction="row" alignItems="center" spacing={2} key={i}>
          {iconForFileExtension(name)}
          <Stack flexGrow={1}>
            <Typography>{name}</Typography>
            <Typography variant="small">Previously Uploaded</Typography>
          </Stack>
        </Stack>
      ))}

      {files.map((file) => (
        <UploadDocumentFile
          key={file.id}
          hashId={hashId}
          file={file}
          type={type}
          icon={iconForFileExtension(file.file.name)}
        />
      ))}
    </Stack>
  );
};
