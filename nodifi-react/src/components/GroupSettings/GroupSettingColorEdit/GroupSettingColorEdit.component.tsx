import { FieldWrapper, GroupSettingColorEditProps, LayoutGrid } from '@/components';
import { GroupSettingColorEditSchemaType, groupSettingColorEditSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import RotateLeftIcon from '@mui/icons-material/RotateLeft';
import { LoadingButton } from '@mui/lab';
import { Stack } from '@mui/material';
import { MuiColorInput } from 'mui-color-input';
import { useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

export const GroupSettingColorEdit = ({ theme, group, saving, onSave, onReset }: GroupSettingColorEditProps) => {
  const colorDefaultValues = useMemo(
    () => ({
      primaryColour: group?.primaryColour ? group.primaryColour : theme?.primaryColour,
      secondaryColour: group?.secondaryColour ? group.secondaryColour : theme?.secondaryColour,
      tertiaryColour: group?.tertiaryColour ? group.tertiaryColour : theme?.tertiaryColour,
      sidebarColour: group?.sidebarColour ? group.sidebarColour : theme?.sidebarColour,
      sidebarTextColour: group?.sidebarTextColour ? group.sidebarTextColour : theme?.sidebarTextColour,
    }),
    [group, theme]
  );

  const methods = useForm<GroupSettingColorEditSchemaType>({
    resolver: zodResolver(groupSettingColorEditSchema),
    defaultValues: colorDefaultValues,
    mode: 'onChange',
  });

  const { handleSubmit, setValue, watch } = methods;

  const primaryColour = watch('primaryColour');
  const secondaryColour = watch('secondaryColour');
  const tertiaryColour = watch('tertiaryColour');
  const sidebarColour = watch('sidebarColour');
  const sidebarTextColour = watch('sidebarTextColour');

  return (
    <Stack spacing={3}>
      <FormProvider {...methods}>
        <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
          <FieldWrapper
            fieldId="primaryColour"
            label="Primary"
            renderField={() => (
              <MuiColorInput
                format="hex"
                value={primaryColour}
                onChange={(value) => setValue('primaryColour', value)}
              />
            )}
          />
          <FieldWrapper
            fieldId="secondaryColour"
            label="Secondary"
            renderField={() => (
              <MuiColorInput
                format="hex"
                value={secondaryColour}
                onChange={(value) => setValue('secondaryColour', value)}
              />
            )}
          />
          <FieldWrapper
            fieldId="tertiaryColour"
            label="Tertiary"
            renderField={() => (
              <MuiColorInput
                format="hex"
                value={tertiaryColour}
                onChange={(value) => setValue('tertiaryColour', value)}
              />
            )}
          />
          <FieldWrapper
            fieldId="sidebarColour"
            label="Sidebar Background"
            renderField={() => (
              <MuiColorInput
                format="hex"
                value={sidebarColour}
                onChange={(value) => setValue('sidebarColour', value)}
              />
            )}
          />
          <FieldWrapper
            fieldId="sidebarTextColour"
            label="Sidebar Text"
            renderField={() => (
              <MuiColorInput
                format="hex"
                value={sidebarTextColour}
                onChange={(value) => setValue('sidebarTextColour', value)}
              />
            )}
          />
        </LayoutGrid>
      </FormProvider>
      <Stack direction={'row'} gap={2} justifyContent={'flex-end'}>
        <LoadingButton
          variant={'light'}
          loading={saving}
          onClick={onReset}
          startIcon={<RotateLeftIcon fontSize={'small'} color={'primary'} />}
        >
          Reset
        </LoadingButton>
        <LoadingButton variant={'contained'} loading={saving} onClick={() => handleSubmit(onSave)()}>
          Save Colours
        </LoadingButton>
      </Stack>
    </Stack>
  );
};
