import { ComponentMapperProps } from '../../../types';
import { AddAssetForm } from './AddAssetForm.component';
import { AddAssetsAndLiabilitiesForm } from './AddAssetsAndLiabilitiesForm.component';
import { AddInvestmentForm } from './AddInvestmentForm.component';
import { AddLiabilityForm } from './AddLiabilityForm.component';
import { AddOwnerOccupiedForm } from './AddOwnerOccupiedForm.component';

export const AddAssetsAndLiabilitiesComponentMapperForm = ({
  option,
  applicants,
  assignedToKind,
  backButtonProps,
  assignedTo,
  onSuccess,
}: ComponentMapperProps) => {
  switch (option.type) {
    case 'AssetForm':
      return (
        <AddAssetForm
          kind={option.kind}
          applicants={applicants}
          assignedTo={assignedTo}
          assignedToKind={assignedToKind}
          backButtonProps={backButtonProps}
          onSuccess={onSuccess}
        />
      );
    case 'LiabilityForm':
      return (
        <AddLiabilityForm
          kind={option.kind}
          applicants={applicants}
          assignedToKind={assignedToKind}
          assignedTo={assignedTo}
          backButtonProps={backButtonProps}
          onSuccess={onSuccess}
        />
      );
    case 'AssetAndLiabilityForm':
      return (
        <AddAssetsAndLiabilitiesForm
          kind={option.kind}
          liability={option.liability}
          applicants={applicants}
          assignedTo={assignedTo}
          assignedToKind={assignedToKind}
          backButtonProps={backButtonProps}
          onSuccess={onSuccess}
        />
      );
    case 'MortgageOwnerOccupiedForm':
      return (
        <AddOwnerOccupiedForm
          applicants={applicants}
          liability={option.liability}
          assignedTo={assignedTo}
          assignedToKind={assignedToKind}
          backButtonProps={backButtonProps}
          onSuccess={onSuccess}
        />
      );
    case 'PropertyInvestmentForm':
      return (
        <AddInvestmentForm
          applicants={applicants}
          liability={option.liability}
          assignedTo={assignedTo}
          assignedToKind={assignedToKind}
          backButtonProps={backButtonProps}
          onSuccess={onSuccess}
        />
      );
    default:
      throw new Error('No mapping defined for this form type');
  }
};
