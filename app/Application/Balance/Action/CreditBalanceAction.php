<?php

namespace App\Application\Balance\Action;

use App\Domain\Balance\Entities\BalanceResult;
use App\Domain\Balance\Entities\BalanceDTO;
use App\Domain\Balance\Services\BalanceValidationService;
use App\Domain\Balance\Services\BalanceService;
use Exception;
use Illuminate\Support\Facades\DB;

final readonly class CreditBalanceAction
{
    public function __construct(
        private BalanceService           $creditService,
        private BalanceValidationService $validationService,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function execute(BalanceDTO $dto): BalanceResult
    {
        DB::beginTransaction();
        try {
            $this->validationService->validate($dto);

            return $this->creditService->credit($dto);
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        } finally {
            DB::commit();
        }
    }
}

