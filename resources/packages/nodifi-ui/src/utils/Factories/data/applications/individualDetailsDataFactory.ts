import { EnablementEnumsIndividualDetailsStatus } from '@/types/enums';
import { Factory as BaseFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Enablement.Data.IndividualDetailsData> {
  protected override definition() {
    return {
      id: faker.string.uuid(),
      name: faker.name.fullName(),
      email: faker.internet.email(),
      mobileNumber: faker.phone.number(),
      role: 'Applicant',
      privacyStatementStatus: faker.helpers.arrayElement(Object.values(EnablementEnumsIndividualDetailsStatus)),
      creditGuideStatus: faker.helpers.arrayElement(Object.values(EnablementEnumsIndividualDetailsStatus)),
      factFindStatus: faker.helpers.arrayElement(Object.values(EnablementEnumsIndividualDetailsStatus)),
      bidStatus: faker.helpers.arrayElement(Object.values(EnablementEnumsIndividualDetailsStatus)),
      cpddStatus: faker.helpers.arrayElement(Object.values(EnablementEnumsIndividualDetailsStatus)),
    };
  }
}

export const IndividualDetailsDataFactory = new Factory();
