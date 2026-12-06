<?php

describe('hooks', function (): void {
    beforeAll(function (): void {
        setupSharedState();
    });

    afterAll(function (): void {
        clearSharedState();
    });
});
