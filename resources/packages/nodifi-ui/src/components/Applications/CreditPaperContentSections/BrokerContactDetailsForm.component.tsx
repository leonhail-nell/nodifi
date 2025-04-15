import RemoveCircleOutline from '@mui/icons-material/RemoveCircleOutline';
import { Autocomplete, Box, Button, Divider, FormControlLabel, Stack, TextField, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { useCreditPaperGroupUsers } from '../../../hooks';
import { CreditPaperContentSchemaType } from '../../../schemas';
import { formatAbnAcn } from '../../../utils';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ContentSection } from '../ContentSection.component';

export const BrokerContactDetailsForm = ({
  brokerContactDetails,
}: {
  brokerContactDetails?: CreditPaperContentSchemaType['brokerContactDetails'];
}) => {
  const { application, creditPaper } = useParams();
  const { data: creditPaperGroupUsers } = useCreditPaperGroupUsers(application, creditPaper, {
    useErrorBoundary: true,
  });
  const { control, watch, setValue } = useFormContext<CreditPaperContentSchemaType>();

  const {
    fields: peopleFields,
    remove: removePeopleField,
    append: appendPeopleField,
  } = useFieldArray({
    control,
    name: 'brokerContactDetails.people',
    keyName: '_id',
  });

  const brokerContactDetailsWatch = watch('brokerContactDetails');

  const brokerContactDetailsSubHeading = useMemo(() => {
    return brokerContactDetailsWatch?.people
      ?.map((person) => person.name)
      .concat(brokerContactDetailsWatch.group?.name || [])
      ?.join(brokerContactDetailsWatch?.people && brokerContactDetailsWatch?.people?.length > 0 ? ' • ' : '');
  }, [brokerContactDetailsWatch.people, brokerContactDetailsWatch.group?.name]);

  const brokerContactDetailsPeopleOptions = useMemo(
    () =>
      creditPaperGroupUsers?.map(
        (user: App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperContent.BrokerContactDetailsUserData) => ({
          label: user.name,
          value: user.id,
        })
      ),
    [creditPaperGroupUsers]
  );

  const handleAppendingPeople = useCallback(
    (person: { label: string; value: string } | null) => {
      const personData = creditPaperGroupUsers?.find((user) => user.id === person?.value);

      if (personData) {
        appendPeopleField({ ...peopleFields, ...personData });
      }
    },
    [appendPeopleField, creditPaperGroupUsers, peopleFields]
  );

  const handleRemovePeople = useCallback(
    (index: number) => {
      removePeopleField(index);
    },
    [removePeopleField]
  );

  return (
    <ContentSection
      heading={'Broker Contact Details'}
      subHeading={brokerContactDetailsSubHeading}
      pageBreak={brokerContactDetailsWatch.pageBreak}
      enabled={brokerContactDetailsWatch.enabled}
      expanded={brokerContactDetailsWatch.expanded}
      onEnabled={(enabled) => setValue('brokerContactDetails.enabled', enabled)}
      onExpanded={(expanded) => setValue('brokerContactDetails.expanded', expanded)}
    >
      <LayoutGrid breakPoints={{ xs: 12 }} container spacing={2}>
        {peopleFields.length > 0 && (
          <Stack divider={<Divider />} spacing={2}>
            {peopleFields.map((person, index) => (
              <Stack key={person._id} direction={'row'} spacing={2} justifyContent={'space-between'}>
                <Stack sx={{ flexGrow: 1 }}>
                  <Typography variant={'label'}>{person.name}</Typography>
                  <Typography>{person.phone}</Typography>
                  <Typography>{person.email}</Typography>
                </Stack>
                <Button
                  onClick={() => handleRemovePeople(index)}
                  startIcon={<RemoveCircleOutline />}
                  variant={'text'}
                  color={'error'}
                >
                  Remove
                </Button>
              </Stack>
            ))}
          </Stack>
        )}

        <FieldWrapper
          fieldId="brokerContactDetails.people"
          renderField={() => (
            <Autocomplete
              id={'statuses'}
              options={
                brokerContactDetailsPeopleOptions?.filter(
                  (person) => !peopleFields.some((p) => p.id === person.value)
                ) ?? []
              }
              value={null}
              renderInput={(params) => <TextField {...params} placeholder={'Add person'} />}
              selectOnFocus
              openOnFocus={false}
              onChange={(_, person) => handleAppendingPeople(person)}
              clearOnBlur
              clearOnEscape
              blurOnSelect
            />
          )}
        />

        {brokerContactDetails?.group && (
          <Stack spacing={2}>
            <Box>
              <Typography variant={'label'}>{brokerContactDetails.group.name}</Typography>
              {brokerContactDetails.group.phone && <Typography>{brokerContactDetails.group.phone}</Typography>}
              {brokerContactDetails.group.email && <Typography>{brokerContactDetails.group.email}</Typography>}
              {brokerContactDetails.group.address && <Typography>{brokerContactDetails.group.address}</Typography>}
            </Box>

            {brokerContactDetails.group.abn && (
              <Box py={1}>
                <Typography>ABN {formatAbnAcn(brokerContactDetails.group.abn)}</Typography>
              </Box>
            )}
          </Stack>
        )}

        <FormControlLabel
          sx={{ marginRight: 3, marginLeft: 0 }}
          label={'Page break after content'}
          data-testid={'brokerContactDetails.pageBreak'}
          control={<CheckboxField control={control} name={'brokerContactDetails.pageBreak'} />}
        />
      </LayoutGrid>
    </ContentSection>
  );
};
