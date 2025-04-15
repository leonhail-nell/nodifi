import { zodResolver } from '@hookform/resolvers/zod';
import RotateLeftIcon from '@mui/icons-material/RotateLeft';
import { Button, Stack } from '@mui/material';
import { useMemo } from 'react';
import { Controller, FormProvider, useForm } from 'react-hook-form';
import { GroupSettingColorEditSchemaType, groupSettingColorEditSchema } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { ColorInputField } from '../Forms/ColorInputField/ColorInputField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

interface GroupSettingColorEditProps {
  theme: App.Data.ThemeData;
  group: App.Data.Groups.GroupData;
  saving: boolean;
  onSave: (data: GroupSettingColorEditSchemaType) => void;
  onReset: () => void;
}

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

  const { handleSubmit, control } = methods;

  return (
    <Stack spacing={3}>
      <FormProvider {...methods}>
        <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
          <FieldWrapper
            fieldId="primaryColour"
            label="Primary"
            renderField={() => (
              <Controller
                name="primaryColour"
                control={control}
                render={({ field }) => <ColorInputField {...field} />}
              />
            )}
          />
          <FieldWrapper
            fieldId="secondaryColour"
            label="Secondary"
            renderField={() => (
              <Controller
                name="secondaryColour"
                control={control}
                render={({ field }) => <ColorInputField {...field} />}
              />
            )}
          />
          <FieldWrapper
            fieldId="tertiaryColour"
            label="Tertiary"
            renderField={() => (
              <Controller
                name="tertiaryColour"
                control={control}
                render={({ field }) => <ColorInputField {...field} />}
              />
            )}
          />
          <FieldWrapper
            fieldId="sidebarColour"
            label="Sidebar Background"
            renderField={() => (
              <Controller
                name="sidebarColour"
                control={control}
                render={({ field }) => <ColorInputField {...field} />}
              />
            )}
          />
          <FieldWrapper
            fieldId="sidebarTextColour"
            label="Sidebar Text"
            renderField={() => (
              <Controller
                name="sidebarTextColour"
                control={control}
                render={({ field }) => <ColorInputField {...field} />}
              />
            )}
          />
        </LayoutGrid>
      </FormProvider>
      <Stack direction={'row'} gap={2} justifyContent={'flex-end'}>
        <Button
          variant={'light'}
          loading={saving}
          onClick={onReset}
          startIcon={<RotateLeftIcon fontSize={'small'} color={'primary'} />}
        >
          Reset
        </Button>
        <Button
          variant={'contained'}
          loading={saving}
          onClick={() => handleSubmit(onSave, (errors) => console.error('Form errors: ', errors))()}
        >
          Save Colours
        </Button>
      </Stack>
    </Stack>
  );
};
