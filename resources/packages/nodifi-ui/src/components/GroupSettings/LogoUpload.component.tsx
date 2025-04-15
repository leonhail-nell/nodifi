import { Box, Button, Divider, FormLabel, Stack, Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { Control, UseFormReset, UseFormSetValue, useFormState } from 'react-hook-form';
import { GroupLogoAcceptedFileTypes } from '../../constants';
import { LogoUploadSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { FileInputField } from '../Forms/FileInputField/FileInputField.component';

export const LogoUpload = ({
  control,
  group,
  loading,
  reset,
  setValue,
  onSave,
  onDelete,
}: {
  control: Control<LogoUploadSchemaType>;
  theme?: App.Data.ThemeData;
  group?: App.Data.Groups.GroupData | null;
  loading: boolean;
  reset: UseFormReset<LogoUploadSchemaType>;
  setValue: UseFormSetValue<LogoUploadSchemaType>;
  onSave: (data: File) => void;
  onDelete: () => void;
}) => {
  const [file, setFile] = useState<File | null>(null);
  const { errors } = useFormState({ control });

  const handleFileSelection = useCallback(
    (file: File | null) => {
      setFile(file);

      if (file) {
        setValue('logoName', file.name);
        setValue('size', file.size);
        setValue('type', file.type);
        return;
      }

      reset();
    },
    [reset, setValue]
  );

  const handleSave = useCallback(() => {
    if (file) {
      onSave(file);
    }
  }, [file, onSave]);

  const handleDelete = useCallback(() => {
    setFile(null);
    onDelete();
  }, [onDelete]);

  return (
    <LayoutGrid container columnSpacing={2}>
      <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
        <Stack spacing={1}>
          <Typography variant={'h4'}>Logo</Typography>
          <Typography color={'text.secondary'}>
            Set the logo to be used in the sidebar and other branded areas.
          </Typography>
        </Stack>
      </LayoutGridItem>
      <LayoutGridItem breakPoints={{ xs: 12, sm: 8 }}>
        <Stack spacing={3}>
          <Stack>
            <FormLabel>Current Logo</FormLabel>
            <Box
              height={200}
              sx={(theme) => ({
                borderRadius: 2,
                border: 1,
                borderColor: theme.palette.grey[200],
                ':hover': { borderColor: '#000' },
              })}
            >
              <Stack alignItems={'center'} justifyContent={'center'} marginTop={6}>
                <Box component={'img'} maxWidth={380} maxHeight={100} src={group?.logoUrl ?? undefined}></Box>
              </Stack>
            </Box>
          </Stack>
          <Stack direction={'row'} gap={3} alignItems={'center'} justifyContent={'space-between'}>
            <FieldWrapper
              fieldId={'logoName'}
              label={'Upload New Logo'}
              error={!!errors.logoName}
              errorMessage={errors.logoName?.message}
              helpText={'Supported file types: PNG, JPG. Maximum file size: 2MB.'}
              renderField={(error) => (
                <FileInputField
                  acceptedTypes={GroupLogoAcceptedFileTypes}
                  fullWidth
                  placeholder={'Select File'}
                  value={file}
                  onChange={(file) => handleFileSelection(file)}
                  error={error}
                  showFileSize
                />
              )}
            />
            <Button
              variant={'contained'}
              loading={loading}
              disabled={!file}
              onClick={handleSave}
              sx={{ marginTop: 1, textWrap: 'nowrap', paddingBlock: 1 }}
            >
              Upload Logo
            </Button>
          </Stack>
          <Divider />
          <Stack direction={'row'} alignItems={'center'} justifyContent={'right'}>
            <Button variant={'light'} onClick={handleDelete} disabled={!group?.logoUrl}>
              Remove Logo
            </Button>
          </Stack>
        </Stack>
      </LayoutGridItem>
    </LayoutGrid>
  );
};
