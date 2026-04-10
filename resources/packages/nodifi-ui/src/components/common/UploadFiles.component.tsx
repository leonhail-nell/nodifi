import UploadFileOutlinedIcon from '@mui/icons-material/UploadFileOutlined';
import { Box, BoxProps, Stack, TextField, Typography } from '@mui/material';
import { ChangeEvent, DragEvent, ReactElement, useCallback, useId, useState } from 'react';

type BaseProps = BoxProps & {
  accepts: string[];
  callToAction?: ReactElement;
};

type UploadFilesProps =
  | (BaseProps & { multiple: true; onFileSelected: (files: File[]) => void })
  | (BaseProps & { multiple?: false; onFileSelected: (file: File) => void });

export const UploadFiles = (props: UploadFilesProps) => {
  // We destructure the props here as we do not want to break the
  // discriminated union required by the file selection handler.
  const {
    accepts,
    callToAction = (
      <>
        <UploadFileOutlinedIcon /> Select File
      </>
    ),
    multiple = false,
    ...rest
  } = props;

  const [isDragging, setIsDragging] = useState(false);

  const id = useId();

  const handleFiles = useCallback(
    (files: File[]) => {
      if (!files.length) return;

      if (props.multiple) {
        props.onFileSelected(files);
      } else {
        props.onFileSelected(files[0]);
      }
    },
    [props]
  );

  const handleDrop = useCallback(
    (e: DragEvent<HTMLDivElement>) => {
      e.preventDefault();

      const files = Array.from(e.dataTransfer.files || []).filter((file) =>
        accepts.some((ext) => file.name.endsWith(ext))
      );

      handleFiles(files);

      setIsDragging(false);
    },
    [accepts, handleFiles]
  );

  const handleDragEnter = useCallback((e: DragEvent<HTMLDivElement>) => {
    e.preventDefault();

    setIsDragging(true);
  }, []);

  const handleDragLeave = useCallback((e: DragEvent<HTMLDivElement>) => {
    e.preventDefault();

    if (e.relatedTarget instanceof Node && e.currentTarget.contains(e.relatedTarget)) return;

    setIsDragging(false);
  }, []);

  const handleChange = useCallback(
    (e: ChangeEvent<HTMLInputElement>) => {
      if (!e.target.files) return;

      const files = Array.from(e.target.files).filter((file) => accepts.some((ext) => file.name.endsWith(ext)));

      handleFiles(files);
    },
    [accepts, handleFiles]
  );

  return (
    <Box
      onDrop={handleDrop}
      onDragOver={(e) => e.preventDefault()}
      onDragEnter={handleDragEnter}
      onDragLeave={handleDragLeave}
      {...rest}
    >
      <Stack
        component="label"
        htmlFor={id}
        p={1}
        direction="row"
        alignItems="center"
        sx={(theme) => ({
          height: '100%',
          alignItems: 'center',
          justifyContent: 'center',
          cursor: 'pointer',
          borderRadius: '4px',
          borderWidth: 2,
          borderStyle: 'dashed',
          borderColor: theme.palette.info.main,
          backgroundColor: isDragging ? theme.palette.info.lighter : 'transparent',
          transition: '0.25s all',
          '&:hover': {
            backgroundColor: theme.palette.info.lighter,
          },
        })}
      >
        <TextField
          id={id}
          type="file"
          sx={{
            display: 'none',
          }}
          slotProps={{
            input: {
              inputProps: {
                multiple,
                accept: accepts.join(','),
              },
            },
          }}
          onChange={handleChange}
        />
        <Typography display={'flex'} alignItems={'center'} gap={1} variant="body1" color={'info'}>
          {callToAction}
        </Typography>
      </Stack>
    </Box>
  );
};
