import { Add } from '@mui/icons-material';
import Description from '@mui/icons-material/DescriptionOutlined';
import Image from '@mui/icons-material/ImageOutlined';
import PictureAsPdf from '@mui/icons-material/PictureAsPdfOutlined';
import { Box, Divider, Stack, TextField, Typography } from '@mui/material';
import { TypeOfDocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { ChangeEvent, DragEvent, useCallback, useState } from 'react';
import { UploadDocumentFile } from './UploadDocumentFile.component';

const DOCUMENT_UPLOAD_ACCEPTED_EXTENSIONS = ['.png', '.jpeg', '.jpg', '.pdf', '.doc', '.docx'];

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
  id: number;
  extraUploadData: Record<string, string>;
}

export const UploadDocument = ({
  hashId,
  onChange,
  previouslyUploaded = [],
  type,
  id,
  extraUploadData,
}: UploadDocumentProps) => {
  const [files, setFiles] = useState<DocumentCollectionFile[]>([]);
  const [isDragging, setIsDragging] = useState(false);

  const processUploadFiles = useCallback(
    (inputFiles: FileList) => {
      const newFiles = Array.from(inputFiles || [])
        .filter((file) => DOCUMENT_UPLOAD_ACCEPTED_EXTENSIONS.some((ext) => file.name.endsWith(ext)))
        .map((file) => ({
          id: file.lastModified.toString() + Date.now().toString(),
          name: file.name,
          isPreviouslyUploaded: false,
          file,
        }));

      setFiles([...files, ...newFiles]);
      onChange?.([...files, ...newFiles]);
    },
    [files, onChange, setFiles]
  );

  const handleChange = useCallback(
    (e: ChangeEvent<HTMLInputElement>) => {
      if (!e.target.files) return;
      processUploadFiles(e.target.files);
    },
    [processUploadFiles]
  );

  const handleDrop = useCallback(
    (e: DragEvent<HTMLDivElement>) => {
      e.preventDefault();
      if (!e.dataTransfer.files) return;
      processUploadFiles(e.dataTransfer.files);
      setIsDragging(false);
    },

    [setIsDragging, processUploadFiles]
  );

  const handleDragEnter = useCallback(
    (e: DragEvent<HTMLDivElement>) => {
      e.preventDefault();
      setIsDragging(true);
    },
    [setIsDragging]
  );

  const handleDragLeave = useCallback(
    (e: DragEvent<HTMLDivElement>) => {
      e.preventDefault();
      if (!e.currentTarget.contains(e.relatedTarget as Node)) {
        setIsDragging(false);
      }
    },
    [setIsDragging]
  );

  return (
    <Stack spacing={1}>
      <Stack>
        <Box
          onDrop={handleDrop}
          onDragOver={(e) => e.preventDefault()}
          onDragEnter={handleDragEnter}
          onDragLeave={handleDragLeave}
        >
          <Stack
            component="label"
            htmlFor={`file-upload-${type}-${id}`}
            p={1}
            direction="row"
            alignItems="center"
            sx={(theme) => ({
              alignItems: 'center',
              justifyContent: 'center',
              cursor: 'pointer',
              borderRadius: '4px',
              borderWidth: 2,
              borderStyle: 'dashed',
              borderColor: theme.palette.info.main,
              backgroundColor: isDragging ? theme.palette.info.lighter : 'transparent',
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
                    accept: DOCUMENT_UPLOAD_ACCEPTED_EXTENSIONS.join(','),
                  },
                },
              }}
              onChange={handleChange}
            />
            <Typography display={'flex'} alignItems={'center'} gap={1} variant="body2" color={'info'}>
              <Add /> Add Files
            </Typography>
          </Stack>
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
            icon={iconForFileExtension(file.file.name)}
            extraUploadData={extraUploadData}
          />
          {i + 1 !== files.length && <Divider />}
        </Stack>
      ))}
    </Stack>
  );
};
