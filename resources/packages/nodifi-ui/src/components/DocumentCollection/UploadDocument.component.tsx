import { Add } from '@mui/icons-material';
import Description from '@mui/icons-material/DescriptionOutlined';
import Image from '@mui/icons-material/ImageOutlined';
import PictureAsPdf from '@mui/icons-material/PictureAsPdfOutlined';
import { Box, Divider, Stack, TextField, Typography } from '@mui/material';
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
    return <PictureAsPdf color="error" />;
  }

  return <Description color="primary" />;
};

export interface DocumentCollectionFile {
  id: string;
  file: File;
}

interface UploadDocumentProps {
  hashId: string;
  onChange?: (files: DocumentCollectionFile[]) => void;
  previouslyUploaded?: string[];
  type: TypeOfDocumentCollectionEnumsDocumentType;
  name: string;
  id: number;
  subjectId: string;
  isForBusiness: boolean;
}

export const UploadDocument = ({
  hashId,
  onChange,
  previouslyUploaded = [],
  type,
  name,
  id,
  subjectId,
  isForBusiness,
}: UploadDocumentProps) => {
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
    <Stack spacing={1}>
      <Stack>
        <Box
          component="label"
          htmlFor={`file-upload-${type}-${id}`}
          sx={(theme) => ({
            display: 'flex',
            alignItems: 'center',
            justifyContent: 'center',
            padding: 1,
            cursor: 'pointer',
            borderRadius: 2,
            borderWidth: 2,
            borderStyle: 'dashed',
            borderColor: theme.palette.primary.main,
            transition: '0.25s all',
          })}
        >
          <TextField
            id={`file-upload-${type}-${id}`}
            type="file"
            sx={{
              display: 'none',
            }}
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
          <Typography display={'flex'} alignItems={'center'} gap={1} variant="body2" color="primary">
            <Add /> Add Files
          </Typography>
        </Box>
      </Stack>

      {previouslyUploaded.map((name, i) => (
        <Stack key={i} spacing={2}>
          <Stack direction="row" alignItems="center" spacing={2}>
            {iconForFileExtension(name)}
            <Stack flexGrow={1}>
              <Typography sx={{ wordBreak: 'break-all' }}>{name}</Typography>
              <Typography variant="small">Previously Uploaded</Typography>
            </Stack>
          </Stack>
          {(files.length || i + 1 !== previouslyUploaded.length) && <Divider />}
        </Stack>
      ))}

      {files.map((file, i) => (
        <Stack key={file.id} spacing={2}>
          <UploadDocumentFile
            hashId={hashId}
            file={file}
            type={type}
            name={name}
            icon={iconForFileExtension(file.file.name)}
            subjectId={subjectId}
            isForBusiness={isForBusiness}
          />
          {i + 1 !== files.length && <Divider />}
        </Stack>
      ))}
    </Stack>
  );
};
