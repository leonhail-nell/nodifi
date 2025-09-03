import Add from '@mui/icons-material/Add';
import { Box, Divider, Stack, TextField, Typography } from '@mui/material';
import { TypeOfDocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { ChangeEvent, DragEvent, useCallback, useId, useState } from 'react';
import { DOCUMENT_UPLOAD_ACCEPTED_EXTENSIONS, DOCUMENT_UPLOAD_MAX_FILE_SIZE } from '../../constants';
import { UploadDocumentFile } from './UploadDocumentFile.component';
interface UploadDocumentProps {
  onFilesSelected?: (files: File[]) => void;
  onFileDeleted?: (file: File) => void;
  type: TypeOfDocumentCollectionEnumsDocumentType;
}

export const UploadDocument = ({ onFilesSelected, onFileDeleted, type }: UploadDocumentProps) => {
  const [files, setFiles] = useState<File[]>([]);
  const [isDragging, setIsDragging] = useState(false);

  const id = useId();

  const processUploadFiles = useCallback(
    (inputFiles: FileList) => {
      const newFiles = Array.from(inputFiles || []).filter((file) =>
        DOCUMENT_UPLOAD_ACCEPTED_EXTENSIONS.some((ext) => file.name.endsWith(ext))
      );

      setFiles([...files, ...newFiles]);
      onFilesSelected?.(newFiles);
    },
    [files, setFiles, onFilesSelected]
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

      {files.map((file, i) => (
        <Stack key={`${i}-${file.name}-${file.size}-${file.lastModified}`} spacing={2}>
          <UploadDocumentFile
            file={file}
            onFileDeleted={(file) => {
              setFiles(files.filter((f) => f !== file));
              onFileDeleted?.(file);
            }}
            errorMessage={file.size > DOCUMENT_UPLOAD_MAX_FILE_SIZE ? 'File is larger than 20MB.' : undefined}
          />
          {i + 1 !== files.length && <Divider />}
        </Stack>
      ))}
    </Stack>
  );
};
