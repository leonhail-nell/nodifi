import { FieldWrapper, FileInputField } from '@/components';
import { GroupLogoFallback, KeyOfGroupLogoFallback } from '@/constants';
import { GroupSettingLogoEditSchemaType, groupSettingLogoEditSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { LoadingButton } from '@mui/lab';
import { Box, Divider, FormLabel, Stack, Typography } from '@mui/material';
import { useCallback, useEffect, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

export const GroupSettingLogoEdit = ({
  theme,
  group,
  loading,
  onUploadLogo,
  onReset,
}: {
  theme: App.Data.ThemeData;
  group: App.Data.Groups.GroupData;
  loading: boolean;
  onUploadLogo: (data: File) => void;
  onReset?: () => void;
}) => {
  const [file, setFile] = useState<File | null>(null);
  const methods = useForm<GroupSettingLogoEditSchemaType>({
    resolver: zodResolver(groupSettingLogoEditSchema),
    defaultValues: {},
    mode: 'onChange',
  });

  const {
    handleSubmit,
    setValue,
    formState: { errors },
  } = methods;

  const onSave = useCallback(
    (data: GroupSettingLogoEditSchemaType) => {
      if (data && file) {
        onUploadLogo(file);
      }
    },
    [file, onUploadLogo]
  );

  const handleSave = useCallback(() => {
    handleSubmit(onSave)();
  }, [handleSubmit, onSave]);

  useEffect(() => {
    if (file) {
      setValue('logoName', file.name);
      setValue('size', file.size);
      setValue('type', file.type);
    } else {
      setValue('logoName', '');
      setValue('size', 0);
      setValue('type', '');
    }
  }, [file, setValue]);

  return (
    <Stack spacing={3}>
      <Stack spacing={1}>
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
            <Box
              component={'img'}
              width={380}
              height={100}
              src={
                group.logoUrl
                  ? group.logoUrl
                  : GroupLogoFallback[theme.logo as KeyOfGroupLogoFallback] || GroupLogoFallback.nodifi
              }
            ></Box>
          </Stack>
        </Box>
      </Stack>
      <Stack spacing={1} marginBottom={2}>
        <Stack direction={'row'} gap={3} alignItems={'center'} justifyContent={'space-between'}>
          <FormProvider {...methods}>
            <FieldWrapper
              fieldId={'logoName'}
              label={'Upload New Logo'}
              error={!!errors.logoName}
              errorMessage={errors.logoName?.message}
              helpText={'Supported file types: PNG, JPG, SVG. Maximum file size: 512KB.'}
              renderField={(error) => (
                <FileInputField
                  fullWidth
                  placeholder={'Select File'}
                  value={file}
                  onChange={(file) => setFile(file)}
                  error={error}
                  showFileSize
                />
              )}
            />
          </FormProvider>
          <LoadingButton
            variant={'contained'}
            loading={loading}
            onClick={handleSave}
            sx={{ width: '25%', height: 40, marginTop: 1 }}
          >
            Upload Logo
          </LoadingButton>
        </Stack>
      </Stack>
      <Divider />
      <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
        <Typography color={'text.secondary'}>Reset the logo back to the system default.</Typography>
        <LoadingButton variant={'light'} onClick={() => onReset?.()}>
          Reset Logo
        </LoadingButton>
      </Stack>
    </Stack>
  );
};
