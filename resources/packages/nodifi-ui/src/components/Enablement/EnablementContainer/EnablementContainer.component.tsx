import { EnablementIndividualDetails } from '@/components';
import { EnablementIndividualApplicationType } from '@/constants';
import { useEnablementIndividualDetails } from '@/hooks';
import { TypeOfNodifiEnumValuesApplicationType } from '@/types/enums';
import { Stack } from '@mui/material';
import { ComponentProps } from 'react';

export interface EnablementContainerProps extends ComponentProps<typeof Stack> {
  guid: string;
  applicationType: TypeOfNodifiEnumValuesApplicationType;
}

export const EnablementContainer = ({ guid, applicationType, ...rest }: EnablementContainerProps) => {
  const { data: individualDetailsData, isLoading } = useEnablementIndividualDetails(guid, {
    useErrorBoundary: true,
    enabled: EnablementIndividualApplicationType.includes(applicationType),
  });

  if (!EnablementIndividualApplicationType.includes(applicationType)) {
    return;
  }

  return (
    <Stack {...rest} id="enablementHeaderContent">
      <EnablementIndividualDetails people={individualDetailsData} loading={isLoading} />
    </Stack>
  );
};
