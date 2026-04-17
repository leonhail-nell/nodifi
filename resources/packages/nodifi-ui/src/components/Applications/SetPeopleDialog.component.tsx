import { zodResolver } from '@hookform/resolvers/zod';
import AddOutlined from '@mui/icons-material/AddOutlined';
import DeleteOutlineSharp from '@mui/icons-material/DeleteOutlineSharp';
import { Button, Divider, MenuItem, Select, Stack, TextField, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useParams } from 'react-router';
import { Modal } from '../../constants';
import { useExistingPeople, useModal } from '../../hooks';
import { SetPeopleSchemaType, setPeopleSchema } from '../../schemas';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

interface SetPeopleDialogProps {
  isForBusinessUse: boolean;
  onSubmit: (data: SetPeopleSchemaType) => void;
}

export const SetPeopleDialog = ({ onSubmit, isForBusinessUse }: SetPeopleDialogProps) => {
  const { application } = useParams();
  const [showSecondaryPerson, setShowSecondaryPerson] = useState(false);
  const { data: peopleData, isSuccess } = useExistingPeople({ application });

  const CREATE_NEW = 'new';

  const methods = useForm<SetPeopleSchemaType>({
    resolver: zodResolver(setPeopleSchema),
    defaultValues: {
      primaryPerson: '',
      secondaryPerson: '',
      secondaryPersonRole: '',
    },
    mode: 'onBlur',
    ...(isSuccess &&
      peopleData?.length > 0 && {
        values: {
          primaryPerson: peopleData[0]?.id ?? '',
        },
      }),
  });

  const {
    control,
    watch,
    setValue,
    handleSubmit,
    formState: { errors },
  } = methods;

  const primaryPersonValue = watch('primaryPerson');
  const secondaryPersonValue = watch('secondaryPerson');

  const [, close, isOpen] = useModal(Modal.SetPeopleDialog);

  const addSecondaryPerson = useCallback(() => {
    setValue('secondaryPerson', peopleData?.find((person) => person.id !== primaryPersonValue)?.id ?? null);
    setValue('secondaryPersonRole', NodifiEnumKindsPart.Applicant);
    setShowSecondaryPerson(true);
  }, [setShowSecondaryPerson, peopleData, setValue, primaryPersonValue]);

  const removeSecondaryPerson = useCallback(() => {
    setValue('secondaryPerson', null);
    setValue('secondaryPersonRole', undefined);
    setShowSecondaryPerson(false);
  }, [setShowSecondaryPerson, setValue]);

  const handleSavePeople = useCallback(() => {
    handleSubmit(
      (data) => {
        onSubmit({
          primaryPerson: data.primaryPerson === CREATE_NEW ? null : data.primaryPerson,
          secondaryPerson: data.secondaryPerson === CREATE_NEW ? null : data.secondaryPerson,
          secondaryPersonRole: data.secondaryPersonRole,
        });
      },
      (error) => console.error('Form Error: ', error)
    )();

    close();
  }, [handleSubmit, onSubmit, close]);

  const showAddPersonButton = useMemo(() => !showSecondaryPerson, [showSecondaryPerson]);

  const handleCancel = useCallback(() => {
    removeSecondaryPerson();
    close();
  }, [removeSecondaryPerson, close]);

  return (
    <BaseDialog
      title={'Set People'}
      primaryAction={{
        text: 'Save',
        onClick: handleSavePeople,
        buttonProps: {
          variant: 'contained',
          color: 'primary',
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleCancel,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      open={isOpen}
      onClose={close}
      fullWidth
      maxWidth="md"
    >
      <Typography>You can set which individuals should be shown on this application.</Typography>
      <Typography mb={2}>This can be done later from the people step on the fact find.</Typography>
      <LayoutGrid columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 6 }} mb={2}>
        <Typography>Person</Typography>
        <Typography>Role</Typography>
        <FieldWrapper
          fieldId={`primaryPerson`}
          error={!!errors?.primaryPerson}
          errorMessage={errors?.primaryPerson?.message}
          disableHelperText
          renderField={(error) => (
            <Controller
              control={control}
              name={`primaryPerson`}
              render={({ field: { ref, onChange, ...field } }) => (
                <Select
                  inputRef={ref}
                  error={error}
                  {...field}
                  onChange={(e) => {
                    onChange(e.target.value);
                  }}
                >
                  {peopleData?.map((person) => (
                    <MenuItem key={person.id} value={person.id} disabled={person.id === secondaryPersonValue}>
                      {person.name}
                    </MenuItem>
                  ))}
                  <Divider />
                  <MenuItem value={CREATE_NEW}>Create New Person</MenuItem>
                </Select>
              )}
            />
          )}
        />
        <FieldWrapper
          fieldId="primaryPersonRole"
          disableHelperText
          renderField={() => <TextField disabled value={'Applicant'} />}
        />
        {showSecondaryPerson && (
          <FieldWrapper
            fieldId={`secondaryPerson`}
            error={!!errors?.secondaryPerson}
            errorMessage={errors?.secondaryPerson?.message}
            disableHelperText
            renderField={(error) => (
              <Controller
                control={control}
                name={`secondaryPerson`}
                render={({ field: { ref, onChange, ...field } }) => (
                  <Select
                    inputRef={ref}
                    error={error}
                    {...field}
                    onChange={(e) => {
                      onChange(e.target.value);
                    }}
                  >
                    {peopleData?.map((person) => (
                      <MenuItem key={person.id} value={person.id} disabled={person.id === primaryPersonValue}>
                        {person.name}
                      </MenuItem>
                    ))}
                    <Divider />
                    <MenuItem value={CREATE_NEW}>Create New Person</MenuItem>
                  </Select>
                )}
              />
            )}
          />
        )}
        {showSecondaryPerson && (
          <Stack direction={'row'} spacing={2}>
            <FieldWrapper
              fieldId="secondaryPersonRole"
              error={!!errors?.secondaryPersonRole}
              errorMessage={errors?.secondaryPersonRole?.message}
              disableHelperText
              renderField={(error) =>
                isForBusinessUse ? (
                  <TextField disabled value={'Applicant'} />
                ) : (
                  <Controller
                    control={control}
                    name={`secondaryPersonRole`}
                    render={({ field: { ref, onChange, ...field } }) => (
                      <Select
                        inputRef={ref}
                        error={error}
                        {...field}
                        onChange={(e) => {
                          onChange(e.target.value);
                        }}
                      >
                        <MenuItem value={NodifiEnumKindsPart.Applicant}>
                          {t(NodifiEnumKindsPart.Applicant, { ns: 'kinds' })}
                        </MenuItem>
                        <MenuItem value={NodifiEnumKindsPart.NonBorrowingSpouse}>
                          {t(NodifiEnumKindsPart.NonBorrowingSpouse, { ns: 'kinds' })}
                        </MenuItem>
                      </Select>
                    )}
                  />
                )
              }
            />
            <Button variant="text" onClick={() => removeSecondaryPerson()} sx={{ minWidth: 'auto', p: 0 }}>
              <DeleteOutlineSharp fontSize="small" color="error" />
            </Button>
          </Stack>
        )}
      </LayoutGrid>
      {showAddPersonButton && (
        <Button variant="light" startIcon={<AddOutlined />} onClick={addSecondaryPerson}>
          Person
        </Button>
      )}
    </BaseDialog>
  );
};
